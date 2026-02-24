<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tarefa extends Model
{
    //
    use SoftDeletes;
    protected $table = 'tarefas';
    protected $fillable = [
        'titulo',
        'autor',
        'descricao',
        'data_hora',
        'categoria_id'
    ];

    public function categoria()
    {
        return $this->hasOne(Categoria::class, 'id', 'categoria_id');
    }
}
