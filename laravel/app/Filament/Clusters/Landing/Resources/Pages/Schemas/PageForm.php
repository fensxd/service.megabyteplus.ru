<?php

namespace App\Filament\Clusters\Landing\Resources\Pages\Schemas;

use App\Filament\Resources\Pages\Schemas\Textarea;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PageForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make('Основная информация')
          ->schema([
            TextInput::make('title')
              ->label('Заголовок')
              ->required()
              ->live(onBlur: true)
              ->afterStateUpdated(fn($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

            TextInput::make('slug')
              ->label('URL SLUG')
              ->required()
              ->unique(ignoreRecord: true),

            Toggle::make('is_published')
              ->label('Опубликовать ?')
              ->default(true),
          ])->columns(2),

        Section::make('Конструктор новой страницы. /блог, новости?')
          ->schema([
            Builder::make('content_blocks')
              ->label('Секции страницы')
              ->blocks([
                Builder\Block::make('hero')
                  ->label('Заглавный баннер страницы')
                  ->schema([
                    TextInput::make('heading')
                      ->label('Заголовок')
                      ->required(),
                    TextInput::make('subheading')
                      ->label('Подзаголовок'),
                    TextInput::make('button_text')
                      ->label('Текст кнопки'),
                    TextInput::make('button_link')
                      ->label('Ссылка кнопки'),
                    FileUpload::make('bg_image')
                      ->label('Фоновое изображение')
                      ->image()
                      ->disk('public')
                      ->directory('b2b/hero'),
                  ]),

                Builder\Block::make('text_section')
                  ->label('Текстовый блок')
                  ->schema([
                    RichEditor::make('content')
                      ->label('Основной текст')
                      ->required(),
                  ]),
              ])
          ]),

        Section::make('SEO')
          ->schema([
            TextInput::make('seo_title')
              ->label('META TITLE')
              ->maxLength(70),
            Textarea::make('seo_description')
              ->label('META DESCRIPTION')
              ->rows(3)
              ->maxLength(160),
            FileUpload::make('og_image')
              ->label('Иконка для превью в ссылке для мессенджеров')
              ->image()
              ->disk('public')
              ->directory('b2b/seo'),
          ]),

      ]);
  }
}
