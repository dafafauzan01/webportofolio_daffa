<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource {
    protected static ?string $model = Profile::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    public static function form(Form $form): Form {
        return $form->schema([
            Forms\Components\Select::make('user_id')->relationship('user', 'nama')->required(),
            Forms\Components\TextInput::make('username')->required(),
            Forms\Components\FileUpload::make('photo_profile')->image()->directory('portfolio'),
            Forms\Components\TextInput::make('short_bio'),
            Forms\Components\Textarea::make('professional_vision'),
            Forms\Components\Textarea::make('mission'),
            Forms\Components\TextInput::make('location'),
            Forms\Components\DatePicker::make('date_of_birth'),
        ]);
    }

    public static function table(Table $table): Table {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.nama'),
            Tables\Columns\TextColumn::make('username'),
            Tables\Columns\TextColumn::make('location'),
        ])->actions([Tables\Actions\EditAction::make()])->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array {
        return ['index' => Pages\ListProfiles::route('/'), 'create' => Pages\CreateProfile::route('/create'), 'edit' => Pages\EditProfile::route('/{record}/edit')];
    }
}