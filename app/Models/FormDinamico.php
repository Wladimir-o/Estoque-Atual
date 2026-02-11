<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormDinamico extends Model
{
    use HasFactory;
    protected $table = "form_dinamico";
    protected $fillable = [

        'nome',
        'cpf',
        'cns',
        'sexo',
        'raca',
        'comunidade',
        'data_nascimento',
        'idade',
        'gestante',
        'nome_mae',
        'outro_pais_paciente',
        'municipio_residencia',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'telefone_paciente',
        'profissional_seguranca_saude',
        'ocupacao_essencial',
        'estado_residencia',
        'cep',
        'orientacao_sexual',
        'identidade_genero',
        'profissional_saude',
        'serviço_publico',
        'contato_profissional',
        'srag',
        'especificacao_evento',
        'internado',
        'sintomatico',
        'morbidades_saude',
        'recebeu_vacina',
        'coleta',
        'realizou_tomografia',
        'nome_notificador',
        'setor_notificador',
        'unidade_notificadora',
        'contato_notificante',
        'email_notificante',
        'estado_notificacao',
        'municipio_notificacao',
        'nome_comunidade',
        //'observacoes',

    ];
}
