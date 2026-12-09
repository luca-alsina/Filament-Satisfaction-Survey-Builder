<?php

use Luca\FilamentSatisfactionSurveyBuilder\Filament\Pages\ShowEntry;
use Luca\FilamentSatisfactionSurveyBuilder\Filament\Pages\ShowForm;
use Luca\FilamentSatisfactionSurveyBuilder\Enums\FilamentFieldTypeEnum;
use Luca\FilamentSatisfactionSurveyBuilder\Filament\Resources\FilamentSatisfactionSurveyFormResource\FilamentSatisfactionSurveyFormResource;
use Luca\FilamentSatisfactionSurveyBuilder\Http\Middleware\SetFormPanel;
use Luca\FilamentSatisfactionSurveyBuilder\Models\SurveyForm;

return [
    /*
    |--------------------------------------------------------------------------
    | Survey Form Model Configuration
    |--------------------------------------------------------------------------
    |
    | The Eloquent model class to use for survey forms throughout the package.
    | Your custom model MUST extend the package base model to keep
    | type-hints, instanceof checks and Filament integration working:
    |
    |   use Luca\FilamentSatisfactionSurveyBuilder\Models\SurveyForm as BaseSurveyForm;
    |
    |   class SurveyForm extends BaseSurveyForm
    |   {
    |       // protected $table = 'survey_forms'; // inherited, override only if needed
    |   }
    |
    | Example: 'survey_form_model' => \App\Models\SurveyForm::class,
    |
    */
    'survey_form_model' => SurveyForm::class,

    'filament-form-user-show-route' => 'filament-satisfaction-survey-builder-users.show',

    'filament-form-show-route' => 'filament-satisfaction-survey-builder.show',

    'form-submission-redirect-resolver' => null,

    'filament-form-user-uri' => 'entries',

    'filament-form-uri' => 'forms',

    'resources' => [
        'FilamentFormResource' => FilamentSatisfactionSurveyFormResource::class,
        'FilamentSatisfactionSurveyFormGroupResource' => \Luca\FilamentSatisfactionSurveyBuilder\Filament\Resources\FilamentSatisfactionSurveyFormGroups\FilamentSatisfactionSurveyFormGroupResource::class,
    ],
    
    'admin-panel-icon' => 'heroicon-o-clipboard-document-list',

    'preview-route' => 'filament-satisfaction-survey-builder.show',

    /*
     * Panel IDs Configuration
     * Configure the panel IDs used for guest and app panels.
     */
    'guest-panel-id' => 'guest',
    'app-panel-id' => 'app',

    /*
     * Login Route Configuration
     * The route name for the login page. Used when redirecting unauthenticated users.
     */
    'login-route' => 'filament.app.auth.login',

    /*
     * Guest Panel Configuration
     * The page class to use for displaying forms in the guest panel.
     * Set to null to use the package default, or provide your own custom page class.
     * Example: \App\Filament\Guest\Pages\ShowForm::class
     */
    'guest-panel-form-page-class' => ShowForm::class,

    /*
     * App Panel Configuration
     * The page class to use for displaying forms in the app panel.
     * Set to null to use the package default, or provide your own custom page class.
     * Example: \App\Filament\App\Pages\ShowForm::class
     */
    'app-panel-form-page-class' => ShowForm::class,

    /*
     * Set Form Panel Middleware Configuration
     * The middleware class to use for setting the panel context based on authentication.
     * Set to null to use the package default, or provide your own custom middleware class.
     * Example: \App\Http\Middleware\SetFormPanel::class
     */
    'set-form-panel-middleware-class' => SetFormPanel::class,

    /*
     * Guest Panel Entry Configuration
     * The page class to use for displaying form entries in the guest panel.
     * Set to null to use the package default, or provide your own custom page class.
     * Example: \App\Filament\Guest\Pages\ShowEntry::class
     */
    'guest-panel-entry-page-class' => ShowEntry::class,

    /*
     * App Panel Entry Configuration
     * The page class to use for displaying form entries in the app panel.
     * Set to null to use the package default, or provide your own custom page class.
     * Example: \App\Filament\App\Pages\ShowEntry::class
     */
    'app-panel-entry-page-class' => ShowEntry::class,

    /*
    |--------------------------------------------------------------------------
    | Field Type Selection Configuration
    |--------------------------------------------------------------------------
    |
    | Toggle field types availability in the admin builder.
    | true = selectable, false = hidden from type selectors.
    |
    */
    'field_type_selection' => [
        FilamentFieldTypeEnum::TEXT->name => true,
        FilamentFieldTypeEnum::TEXTAREA->name => true,
        FilamentFieldTypeEnum::SELECT->name => true,
        FilamentFieldTypeEnum::SELECT_MULTIPLE->name => true,
        FilamentFieldTypeEnum::RICH_EDITOR->name => true,
        FilamentFieldTypeEnum::TOGGLE->name => true,
        FilamentFieldTypeEnum::CHECKBOX->name => true,
        FilamentFieldTypeEnum::CHECKBOX_LIST->name => true,
        FilamentFieldTypeEnum::RADIO->name => true,
        FilamentFieldTypeEnum::DATE_TIME_PICKER->name => true,
        FilamentFieldTypeEnum::DATE_PICKER->name => true,
        FilamentFieldTypeEnum::TIME_PICKER->name => true,
        FilamentFieldTypeEnum::MARKDOWN_EDITOR->name => true,
        FilamentFieldTypeEnum::COLOR_PICKER->name => true,
        FilamentFieldTypeEnum::FILE_UPLOAD->name => true,
        FilamentFieldTypeEnum::REPEATER->name => true,
        FilamentFieldTypeEnum::HEADING->name => true,
        FilamentFieldTypeEnum::STAR_RATING->name => true,
    ],

    /*
     |--------------------------------------------------------------------------
     | Tenancy Configuration
     |--------------------------------------------------------------------------
     |
     | Configure multi-tenancy settings.
     |
     */
    'tenancy' => [
        // Enable tenancy support
        'enabled' => false,

        // The Tenant model class (e.g., App\Models\Team::class, App\Models\Organization::class)
        'model' => null,

        // The tenant relationship name (defaults to snake_case of tenant model class name)
        // For example: Team::class -> 'team', Organization::class -> 'organization'
        // This should match what you configure in your Filament Panel:
        // ->tenantOwnershipRelationshipName('team')
        'relationship_name' => null,

        // The tenant column name (defaults to snake_case of tenant model class name + '_id')
        // You can override this if needed
        'column' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Emails Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the notification emails field in the form builder.
    |
    | 'user_model': The User model class to use for the select field.
    |               Set to null to use TagsInput for manual email entry.
    |               Default: 'App\Models\User'
    |
    | Example: 'user_model' => null, // Use TagsInput instead
    |
    */
    'user_model' => 'App\Models\User',
    'user_title_attribute' => 'name',
    'user_email_attribute' => 'email',

    // Real database columns of the users table used by the search box of the
    // "users" relation manager. Required when 'user_title_attribute' is a model
    // accessor (not a column). Null = search 'user_title_attribute' itself.
    // Example: ['first_name', 'last_name', 'email']
    'user_search_columns' => null,
];
