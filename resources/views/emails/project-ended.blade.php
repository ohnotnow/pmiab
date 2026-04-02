<x-mail::message>
# Project {{ $project->status->label() }}

The project **{{ $project->name }}** ({{ $project->code }}) has been marked as **{{ $project->status->label() }}**.

@if($project->actual_end_date)
**Ended:** {{ $project->actual_end_date->format('d M Y') }}
@endif

<x-mail::button :url="route('projects.show', $project)">
View Project
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
