<x-mail::message>
# New Project Created

A new project has been created and you've been added as a member.

**Project:** {{ $project->name }} ({{ $project->code }})
**Owner:** {{ $project->owner->forenames }} {{ $project->owner->surname }}
@if($project->start_date)
**Start Date:** {{ $project->start_date->format('d M Y') }}
@endif
@if($project->target_end_date)
**Target End Date:** {{ $project->target_end_date->format('d M Y') }}
@endif

<x-mail::button :url="route('projects.show', $project)">
View Project
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
