<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkillResource extends Resource {
    protected static ?string $model = Skill::class;
    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    public static function form(Form $form): Form {
        return $form->schema([
            // Pilih User yang punya skill
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'nama')
                ->required(),
                
            // Input Nama Skill
            Forms\Components\TextInput::make('skill_name')
                ->required()
                ->maxLength(255),
                
            // 🔥 FIX: Mengubah input teks biasa menjadi Pilihan Dropdown (Select) sesuai ERD
            Forms\Components\Select::make('proficiency_level')
                ->options([
                    'Beginner' => 'Beginner',
                    'Intermediate' => 'Intermediate',
                    'Advanced' => 'Advanced',
                    'Expert' => 'Expert',
                ])
                ->required()
                ->placeholder('Pilih Tingkat Kemahiran'),
                
            // Input Kategori Skill (Opsional)
            Forms\Components\TextInput::make('category')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.nama')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('skill_name')
                ->searchable(),
            Tables\Columns\TextColumn::make('proficiency_level')
                ->badge() // Dibikin bentuk badge biar makin pro dan estetik tampilannya
                ->color(fn (string $state): string => match ($state) {
                    'Beginner' => 'gray',
                    'Intermediate' => 'info',
                    'Advanced' => 'warning',
                    'Expert' => 'success',
                    default => 'slate',
                }),
            Tables\Columns\TextColumn::make('category'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make()
        ]);
    }

    public static function getPages(): array {
        return [
            'index' => Pages\ListSkills::route('/'),
            'create' => Pages\CreateSkill::route('/create'),
            'edit' => Pages\EditSkill::route('/{record}/edit'),
        ];
    }
}