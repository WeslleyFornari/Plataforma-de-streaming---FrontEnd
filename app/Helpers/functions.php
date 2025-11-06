<?php

function FirstName($name){
    $nome = explode(' ', trim($name));
    return $nome[0];
}
function getMoney($value, $moeda = null)
{
    if ($value === null) {
        return '0,00';
    }
    if ($moeda !== null) {
        return $moeda . " " . number_format($value, 2, ',', '.');
    } else {
        return @number_format($value, 2, ',', '.');
    }
}

if (!function_exists('customAsset')) {
    /**
     * Gera uma URL para o recurso com uma URL base personalizada.
     *
     * @param string $path Caminho para o arquivo.
     * @param string|null $baseUrl URL base personalizada.
     * @return string
     */
    function customAsset($path, $baseUrl = null)
    {
        $baseUrl = $baseUrl ?: config('app.custom_asset_url', env('CUSTOM_ASSET_URL', url('/')));
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

function estados() {
    return [
        'AC' => 'Acre',
        'AL' => 'Alagoas',
        'AP' => 'Amapá',
        'AM' => 'Amazonas',
        'BA' => 'Bahia',
        'CE' => 'Ceará',
        'DF' => 'Distrito Federal',
        'ES' => 'Espírito Santo',
        'GO' => 'Goiás',
        'MA' => 'Maranhão',
        'MT' => 'Mato Grosso',
        'MS' => 'Mato Grosso do Sul',
        'MG' => 'Minas Gerais',
        'PA' => 'Pará',
        'PB' => 'Paraíba',
        'PR' => 'Paraná',
        'PE' => 'Pernambuco',
        'PI' => 'Piauí',
        'RJ' => 'Rio de Janeiro',
        'RN' => 'Rio Grande do Norte',
        'RS' => 'Rio Grande do Sul',
        'RO' => 'Rondônia',
        'RR' => 'Roraima',
        'SC' => 'Santa Catarina',
        'SP' => 'São Paulo',
        'SE' => 'Sergipe',
        'TO' => 'Tocantins',
    ];
}

function acharEmail($token) {
    $resets = DB::table('password_resets')
        ->where('token', $token)
        ->first();

    return $resets->email;
}

