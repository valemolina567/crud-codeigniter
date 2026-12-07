<?php

namespace App\Controllers;

use App\Libraries\AffinityService;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Test de compatibilidad con personajes de JoJo (Core).
 * Las respuestas se guardan en sesión mientras se contesta; el intento solo se guarda en la
 * base de datos cuando están TODAS las preguntas activas respondidas (regla de negocio).
 */
class TestController extends BaseController
{
    private function usuarioId(): int
    {
        return (int) session()->get('userId');
    }

    /** Presentación del test, botón para comenzar e historial de intentos. */
    public function index()
    {
        $db = db_connect();

        $historial = $db->table('quiz_attempts a')
            ->select('a.id, a.taken_at, a.top_compatibility, c.name AS personaje')
            ->join('characters c', 'c.id = a.top_character_id', 'left')
            ->where('a.user_id', $this->usuarioId())
            ->orderBy('a.taken_at', 'DESC')->orderBy('a.id', 'DESC')
            ->get()->getResultArray();

        return view('test/index', [
            'titulo'          => 'Test de compatibilidad',
            'totalPreguntas'  => $db->table('quiz_questions')->where('is_active', 1)->countAllResults(),
            'historial'       => $historial,
        ]);
    }

    /** Empieza un intento nuevo: carga las preguntas activas y reinicia las respuestas. */
    public function iniciar()
    {
        $filas = db_connect()->table('quiz_questions')->select('id')->where('is_active', 1)
            ->orderBy('position')->orderBy('id')->get()->getResultArray();

        if ($filas === []) {
            return redirect()->to('/test')->with('error', 'El test aún no tiene preguntas activas.');
        }

        session()->set([
            'test_preguntas'  => array_map('intval', array_column($filas, 'id')),
            'test_indice'     => 0,
            'test_respuestas' => [],
        ]);

        return redirect()->to('/test/pregunta');
    }

    /** Muestra la pregunta actual con barra de progreso. */
    public function pregunta()
    {
        $preguntas = session()->get('test_preguntas');
        if (empty($preguntas)) {
            return redirect()->to('/test');
        }

        $indice     = (int) session()->get('test_indice');
        $respuestas = session()->get('test_respuestas') ?? [];
        $db         = db_connect();

        $pregunta = $db->table('quiz_questions')->where('id', $preguntas[$indice] ?? 0)->get()->getRowArray();
        if (! $pregunta) {
            return redirect()->to('/test')->with('error', 'No se pudo cargar la pregunta. Inténtalo de nuevo.');
        }

        $total = count($preguntas);

        return view('test/pregunta', [
            'titulo'      => 'Test de compatibilidad',
            'pregunta'    => $pregunta,
            'opciones'    => $db->table('quiz_options')->where('question_id', $pregunta['id'])->orderBy('id')->get()->getResultArray(),
            'seleccion'   => $respuestas[$pregunta['id']] ?? null,
            'numero'      => $indice + 1,
            'total'       => $total,
            'porcentaje'  => (int) round(($indice + 1) / $total * 100),
            'esUltima'    => $indice === $total - 1,
        ]);
    }

    /** Guarda la respuesta y avanza, retrocede o finaliza el test. */
    public function responder()
    {
        $preguntas = session()->get('test_preguntas');
        if (empty($preguntas)) {
            return redirect()->to('/test');
        }

        $indice     = (int) session()->get('test_indice');
        $preguntaId = (int) ($preguntas[$indice] ?? 0);
        $respuestas = session()->get('test_respuestas') ?? [];
        $accion     = (string) $this->request->getPost('accion');
        $opcionId   = (int) $this->request->getPost('option_id');

        if (! in_array($accion, ['anterior', 'siguiente'], true)) {
            return redirect()->to('/test/pregunta')->with('error', 'Acción no válida.');
        }

        // VALIDACIÓN EN SERVIDOR: la opción enviada debe pertenecer a la pregunta actual
        if ($opcionId > 0) {
            $valida = db_connect()->table('quiz_options')
                ->where(['id' => $opcionId, 'question_id' => $preguntaId])->countAllResults() > 0;

            if (! $valida) {
                return redirect()->to('/test/pregunta')->with('error', 'La opción seleccionada no es válida.');
            }
            $respuestas[$preguntaId] = $opcionId;
        } elseif ($accion === 'siguiente' && ! isset($respuestas[$preguntaId])) {
            return redirect()->to('/test/pregunta')->with('error', 'Selecciona una opción para continuar.');
        }

        session()->set('test_respuestas', $respuestas);

        if ($accion === 'anterior') {
            session()->set('test_indice', max(0, $indice - 1));

            return redirect()->to('/test/pregunta');
        }

        if ($indice < count($preguntas) - 1) {
            session()->set('test_indice', $indice + 1);

            return redirect()->to('/test/pregunta');
        }

        // Última pregunta: el intento solo es válido si TODAS fueron respondidas
        foreach ($preguntas as $posicion => $id) {
            if (! isset($respuestas[$id])) {
                session()->set('test_indice', $posicion);

                return redirect()->to('/test/pregunta')->with('error', 'Quedó una pregunta sin responder.');
            }
        }

        $intentoId = (new AffinityService())->guardarIntento($this->usuarioId(), $respuestas);
        session()->remove(['test_preguntas', 'test_indice', 'test_respuestas']);

        return redirect()->to('/test/resultado/' . $intentoId);
    }

    /** Resultado de un intento: personaje principal y ranking. Solo el dueño puede verlo. */
    public function resultado(int $id)
    {
        $db      = db_connect();
        $intento = $db->table('quiz_attempts')->where(['id' => $id, 'user_id' => $this->usuarioId()])->get()->getRowArray();

        if (! $intento) {
            throw PageNotFoundException::forPageNotFound('Intento no encontrado.');
        }

        $ranking = $db->table('attempt_results r')
            ->select('r.compatibility, c.id, c.name, c.stand_name, c.role, c.description, p.number AS parte_numero, p.title AS parte_titulo, '
                . '(SELECT url FROM character_images ci WHERE ci.character_id = c.id ORDER BY ci.id LIMIT 1) AS imagen', false)
            ->join('characters c', 'c.id = r.character_id')
            ->join('jojo_parts p', 'p.id = c.part_id')
            ->where('r.attempt_id', $id)
            ->orderBy('r.compatibility', 'DESC')
            ->get()->getResultArray();

        // Personaje cuyo cálculo se detalla: por defecto el principal; se puede elegir otro del ranking (?personaje=ID)
        $seleccionado = $ranking[0] ?? null;
        $pedido       = (int) $this->request->getGet('personaje');
        foreach ($ranking as $fila) {
            if ((int) $fila['id'] === $pedido) {
                $seleccionado = $fila;
                break;
            }
        }

        // Recorrido de tablas: respuestas del intento → opciones → pesos hacia ese personaje
        $detalle = $seleccionado
            ? (new AffinityService())->detalleCalculo($id, (int) $seleccionado['id'])
            : [];

        return view('test/resultado', [
            'titulo'       => 'Tu resultado',
            'intento'      => $intento,
            'top'          => $ranking[0] ?? null,
            'ranking'      => array_slice($ranking, 1, 5),
            'seleccionado' => $seleccionado,
            'detalle'      => $detalle,
        ]);
    }
}
