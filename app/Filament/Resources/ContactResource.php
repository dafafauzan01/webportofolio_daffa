<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactResource extends Resource {
    protected static ?string $model = Contact::class;
    protected static ?string $navigationIcon = 'heroicon-o-phone';

    public static function form(Form $form): Form {
        return $form->schema([
            Forms\Components\Select::make('user_id')->relationship('user', 'nama')->required(),
            Forms\Components\TextInput::make('contact_type')->required(),
            Forms\Components\TextInput::make('contact_value')->required(),
            Forms\Components\Toggle::make('is_public')->default(true),
        ]);
    }

    public static function table(Table $table): Table {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.nama'),
            Tables\Columns\TextColumn::make('contact_type'),
            Tables\Columns\TextColumn::make('contact_value'),
        ])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array {
        return ['index' => Pages\ListContacts::route('/'), 'create' => Pages\CreateContact::route('/create'), 'edit' => Pages\EditContact::route('/{record}/edit')];
    }
}