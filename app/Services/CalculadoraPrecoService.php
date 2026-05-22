<?php

namespace App\Services;

use App\Models\Construcao;
use App\Models\Modelo;
use App\Models\PrazoTabelaPreco;

class CalculadoraPrecoService
{
    public function calcular(
        Modelo $modelo,
        Construcao $construcao,
        PrazoTabelaPreco $prazo
    ): array {

        $precoModelo = (float) $modelo->preco_base;

        $precoConstrucao = (float) $construcao->preco;

        $markup = (float) $prazo->markup;

        $acrescimoFixo = (float) (
            $prazo->acrescimo_fixo ?? 0
        );

        $acrescimoPercentual = (float) (
            $prazo->acrescimo_percentual ?? 0
        );

        /*
        |--------------------------------------------------------------------------
        | Soma Base
        |--------------------------------------------------------------------------
        */

        $subtotal = (
            $precoModelo +
            $precoConstrucao
        );

        /*
        |--------------------------------------------------------------------------
        | Aplicação do Markup
        |--------------------------------------------------------------------------
        */

        $valorComMarkup = (
            $subtotal *
            $markup
        );

        /*
        |--------------------------------------------------------------------------
        | Acréscimo Percentual
        |--------------------------------------------------------------------------
        */

        $valorPercentual = (
            $valorComMarkup *
            ($acrescimoPercentual / 100)
        );

        /*
        |--------------------------------------------------------------------------
        | Valor Final
        |--------------------------------------------------------------------------
        */

        $valorFinal = (
            $valorComMarkup +
            $acrescimoFixo +
            $valorPercentual
        );

        return [

            'preco_modelo' => round(
                $precoModelo,
                2
            ),

            'preco_construcao' => round(
                $precoConstrucao,
                2
            ),

            'subtotal' => round(
                $subtotal,
                2
            ),

            'markup' => $markup,

            'valor_com_markup' => round(
                $valorComMarkup,
                2
            ),

            'acrescimo_fixo' => round(
                $acrescimoFixo,
                2
            ),

            'acrescimo_percentual' => round(
                $acrescimoPercentual,
                2
            ),

            'valor_percentual' => round(
                $valorPercentual,
                2
            ),

            'valor_final' => round(
                $valorFinal,
                2
            ),
        ];
    }
}