<?php

namespace App\Filament\Resources\WarningLetters\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WarningLetterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('letter_number')
                    ->required(),
                TextInput::make('type')
                    ->required()
                    ->default('SP1'),
                TextInput::make('attachment')
                    ->required()
                    ->default('3 lembar'),
                TextInput::make('academic_year')
                    ->required(),
                DatePicker::make('issued_date')
                    ->required(),
            ]);
    }
}
