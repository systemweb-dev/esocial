<?php

use NFePHP\eSocial\Event;

function exemploComTpJornada(string $code, int $tpJornada): stdClass
{
    $std = exampleInput(exampleFile($code));
    $contrato = $code === 's2200' ? $std->vinculo->infocontrato : $std->infocontrato;
    $contrato->horcontratual->tpjornada = $tpJornada;

    return $std;
}

/*
 * TS_tpJornada (tipos.xsd): 2 a 7, 9 e, desde o pacote 2026-12-01 (NT 08/2026, item 3.2), 13 a 19.
 * As datas de vigência de cada valor são regra do governo.
 */
it('aceita os valores de tpJornada do XSD', function (string $code, int $tpJornada) {
    $std = exemploComTpJornada($code, $tpJornada);
    $event = Event::$code($this->configJson, $std, $this->certificate, '2026-12-01 10:00:00');

    $document = eventDocument($event);

    expect($document->getElementsByTagName('tpJornada')->item(0)->textContent)->toBe((string) $tpJornada);
})->with(['s2200', 's2206'])->with([2, 9, 13, 14, 15, 16, 17, 18, 19]);

it('recusa tpJornada fora dos valores do XSD', function (string $code, int $tpJornada) {
    $std = exemploComTpJornada($code, $tpJornada);

    Event::$code($this->configJson, $std, $this->certificate, '2026-12-01 10:00:00');
})->with(['s2200', 's2206'])->with([1, 8, 10, 12, 20])->throws(Exception::class, 'tpjornada');
