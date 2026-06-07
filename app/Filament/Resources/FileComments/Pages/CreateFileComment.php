<?php

namespace App\Filament\Resources\FileComments\Pages;

use App\Filament\Resources\FileComments\FileCommentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFileComment extends CreateRecord
{
    protected static string $resource = FileCommentResource::class;
}
