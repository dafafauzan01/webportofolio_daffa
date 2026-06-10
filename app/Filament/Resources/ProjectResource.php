<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource {
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form {
        return $form->schema([
            Forms\Components\Select::make('user_id')->relationship('user', 'nama')->required(),
            Forms\Components\TextInput::make('project_title')->required(),
            Forms\Components\TextInput::make('project_type'),
            Forms\Components\TextInput::make('role'),
            Forms\Components\TextInput::make('client_name'),
            Forms\Components\DatePicker::make('start_date'),
            Forms\Components\DatePicker::make('end_date'),
            Forms\Components\Toggle::make('is_ongoing'),
            Forms\Components\Textarea::make('description'),
            Forms\Components\TextInput::make('technologies'),
            Forms\Components\TextInput::make('project_url'),
            Forms\Components\TextInput::make('github_url'),
            Forms\Components\FileUpload::make('thumbnail')->image()->directory('projects'),
        ]);
    }

    public static function table(Table $table): Table {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.nama'),
            Tables\Columns\TextColumn::make('project_title'),
            Tables\Columns\IconColumn::make('is_ongoing')->boolean(),
        ])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array {
        return ['index' => Pages\ListProjects::route('/'), 'create' => Pages\CreateProject::route('/create'), 'edit' => Pages\EditProject::route('/{record}/edit')];
    }
}