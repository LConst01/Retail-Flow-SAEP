<?php

namespace App\Filament\Resources\MovimentoResource\Pages;

use App\Filament\Resources\MovimentoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Estoque;
use Filament\Notifications\Notification;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;

    protected function beforeCreate(): void
    {
        $data=$this->data;
        $estoque = Estoque::find($data['estoque_id']);
        $quantidade = (int)$data['quantidade'];
        $tipo = $data['tipo_movimento'];

        if(!$estoque){
            Notification::make()
                ->title('Estoque não encontrado')
                ->body('Selecione um produto válido')
                ->danger()
                ->send();

            $this->hsalt();
        }
        if($tipo === 'saida' &&)
    }
    