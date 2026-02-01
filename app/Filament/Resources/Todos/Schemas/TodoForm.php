<?php

namespace App\Filament\Resources\Todos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TodoForm
{
public static function configure(Schema $schema): Schema
{
return $schema
->components([
TextInput::make('title')->required(),
MarkdownEditor::make('description')->nullable(),
FileUpload::make('image')->image()->disk('public')->nullable(),
Toggle::make('completed')->default(false),
]);
}
}