<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Personal Information')
                    ->description('User personal details and authentication')
                    ->icon('heroicon-o-user')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('avatar')
                            ->label('Profile Picture')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->directory('avatars')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->helperText('Max 2MB. Recommended: 400x400px')
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., John Doe')
                            ->prefixIcon('heroicon-o-user'),

                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('user@example.com')
                            ->prefixIcon('heroicon-o-envelope'),

                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255)
                            ->placeholder('Min. 8 characters')
                            ->prefixIcon('heroicon-o-lock-closed')
                            ->helperText(
                                fn(string $context): string =>
                                $context === 'edit'
                                    ? 'Leave blank to keep current password'
                                    : 'Minimum 8 characters'
                            ),

                        TextInput::make('google_id')
                            ->label('Google ID')
                            ->maxLength(255)
                            ->placeholder('Google account ID')
                            ->prefixIcon('heroicon-o-globe-alt')
                            ->disabled(fn($record) => $record && filled($record->google_id))
                            ->helperText('Connected via Google OAuth'),
                    ]),

                Section::make('Role & Permissions')
                    ->description('User role and administrative access')
                    ->icon('heroicon-o-shield-check')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        Select::make('role')
                            ->label('Role')
                            ->options([
                                'user' => 'User',
                                'moderator' => 'Moderator',
                                'admin' => 'Admin',
                            ])
                            ->default('user')
                            ->required()
                            ->native(false)
                            ->prefixIcon('heroicon-o-user-group')
                            ->helperText('Define user role and access level'),

                        Toggle::make('is_admin')
                            ->label('Admin Access')
                            ->helperText('Grant full administrative privileges')
                            ->inline(false)
                            ->default(false)
                            ->onIcon('heroicon-o-shield-check')
                            ->offIcon('heroicon-o-shield-exclamation'),
                    ]),

                Section::make('Verification & Timestamps')
                    ->description('Email verification and account activity')
                    ->icon('heroicon-o-clock')
                    ->collapsible()
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        DateTimePicker::make('email_verified_at')
                            ->label('Email Verified At')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->prefixIcon('heroicon-o-check-badge')
                            ->helperText('When user verified their email'),

                        DateTimePicker::make('created_at')
                            ->label('Account Created')
                            ->native(false)
                            ->disabled()
                            ->displayFormat('d/m/Y H:i')
                            ->prefixIcon('heroicon-o-calendar')
                            ->visibleOn('edit'),

                        DateTimePicker::make('updated_at')
                            ->label('Last Updated')
                            ->native(false)
                            ->disabled()
                            ->displayFormat('d/m/Y H:i')
                            ->prefixIcon('heroicon-o-clock')
                            ->visibleOn('edit'),
                    ]),
            ]);
    }
}
