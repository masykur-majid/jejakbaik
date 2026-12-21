<?php

namespace App\Filament\Resources\StudentPoints\Tables;

use App\Filament\Imports\StudentImporter;
use App\Models\Student;
use App\Models\WarningLetter;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentPointsTable
{
    
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nisn'),
                TextColumn::make('student_name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('classGroup.class_name'),
                TextColumn::make('current_point')
                    ->label('Point')
                    ->badge()
                   
                    
            ])
            ->filters([
                 SelectFilter::make('class_group_id')
                    ->label('Class Name')
                    ->relationship('classgroup', 'class_name')
                    ->placeholder('-'),
                SelectFilter::make('point_threshold')
                    ->label('Kondisi Poin Siswa')
                    ->options([
                        'lte_100' => 'Kurang dari atau sama dengan 100',
                        'lte_50' => 'Kurang dari atau sama dengan 50',
                        'zero' => 'Tepat 0 poin',
                    ])
                    ->placeholder('Semua kondisi')
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'lte_100' => $query->where('current_point', '<=', 100),
                        'lte_50' => $query->where('current_point', '<=', 50),
                        'zero' => $query->where('current_point', '=', 0),
                        default => null,
                    }),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns([
                'default' => 1,
                'md' => 2,
            ])
            ->filtersApplyAction(
                fn (Action $action) => $action
                    ->label('Terapkan')
                    ->extraAttributes(['class' => 'student-points-filter-apply'], merge: true),
            )
            ->recordActions([
                Action::make('view_sp1')
                    ->label('Lihat SP1')
                    ->icon('heroicon-o-document-text')
                    ->visible(fn (Student $record): bool => WarningLetter::query()
                        ->where('student_id', $record->id)
                        ->where('type', 'SP1')
                        ->exists())
                    ->url(fn (Student $record): string => route(
                        'warning-letter.print',
                        WarningLetter::query()
                            ->where('student_id', $record->id)
                            ->where('type', 'SP1')
                            ->firstOrFail()
                    ))
                    ->openUrlInNewTab(),
                Action::make('create_sp1')
                    ->label('Terbitkan SP-1')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->visible(fn (Student $record): bool => $record->current_point <= 100 && !WarningLetter::query()
                                        ->where('student_id', $record->id)
                                        ->where('type', 'SP1')
                                        ->exists())
                    ->schema([
                        TextInput::make('letter_number')
                            ->label('Nomor Surat')
                            ->helperText('Silakan hubungi admin untuk mendapatkan nomor surat dan tanggal terbit')
                            ->required(),
                        DatePicker::make('issued_date')
                            ->label('Tanggal Terbit')
                            ->default(now())
                            ->required(),
                    ])
                   ->action(function (Student $record, array $data) {
                        $letter = WarningLetter::query()->firstOrCreate(
                            ['student_id' => $record->id, 'type' => 'SP1'],
                            [
                                'letter_number' => $data['letter_number'],
                                'attachment' => '3 lembar',
                                'academic_year' => '2025/2026',
                                'issued_date' => $data['issued_date'],
                            ],
                        );

                        return redirect()->route('warning-letter.print', $letter);
                    }),

                Action::make('view_sp2')
                    ->label('Lihat SP2')
                    ->icon('heroicon-o-document-text')
                    ->visible(fn (Student $record): bool => WarningLetter::query()
                        ->where('student_id', $record->id)
                        ->where('type', 'SP2')
                        ->exists())
                    ->url(fn (Student $record): string => route(
                        'warning-letter.print',
                        WarningLetter::query()
                            ->where('student_id', $record->id)
                            ->where('type', 'SP2')
                            ->firstOrFail()
                    ))
                    ->openUrlInNewTab(),
                Action::make('create_sp2')
                    ->label('Terbitkan SP-2')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->visible(fn (Student $record): bool => $record->current_point <= 50 && !WarningLetter::query()
                                        ->where('student_id', $record->id)
                                        ->where('type', 'SP2')
                                        ->exists())
                    ->schema([
                        TextInput::make('letter_number')
                            ->label('Nomor Surat')
                            ->helperText('Silakan hubungi admin untuk mendapatkan nomor surat dan tanggal terbit')
                            ->required(),
                        DatePicker::make('issued_date')
                            ->label('Tanggal Terbit')
                            ->default(now())
                            ->required(),
                    ])
                   ->action(function (Student $record, array $data) {
                        $letter = WarningLetter::query()->firstOrCreate(
                            ['student_id' => $record->id, 'type' => 'SP2'],
                            [
                                'letter_number' => $data['letter_number'],
                                'attachment' => '3 lembar',
                                'academic_year' => '2025/2026',
                                'issued_date' => $data['issued_date'],
                            ],
                        );

                        return redirect()->route('warning-letter.print', $letter);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }
}
