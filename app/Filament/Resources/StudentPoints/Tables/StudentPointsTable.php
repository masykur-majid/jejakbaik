<?php

namespace App\Filament\Resources\StudentPoints\Tables;

use App\Filament\Imports\StudentImporter;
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
                TextColumn::make('current_points')
                    ->label('Point')
                    ->badge()
                    ->color(fn (int $state): string => match(true) {
                        $state <= 0 => 'Colour4',
                        $state <= 50 => 'danger',
                        $state <= 100 => 'warning',
                        default       => 'success',
                    })
                    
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
                        'lte_100' => $query->where('current_points', '<=', 100),
                        'lte_50' => $query->where('current_points', '<=', 50),
                        'zero' => $query->where('current_points', '=', 0),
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
                ViewAction::make(),
                Action::make('create_sp1')
                    ->label('Terbitkan SP 1')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->visible(fn ($record) => $record->current_points <= 100) // Muncul jika poin <= 100
                    ->schema([
                        TextInput::make('letter_number')
                            ->label('Nomor Surat')
                            ->required(),
                        DatePicker::make('issued_date')
                            ->label('Tanggal Terbit')
                            ->default(now())
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $letter = \App\Models\WarningLetter::create([
                            'student_id' => $record->id,
                            'letter_number' => $data['letter_number'],
                            'type' => 'SP1',
                            'attachment' => '3 lembar',
                            'academic_year' => '2025/2026',
                            'issued_date' => $data['issued_date'],
                        ]);

                        // Redirect atau tampilkan notifikasi sukses dengan link download
                        return redirect()->route('warning-letter.print', $letter);
                    })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }
}
