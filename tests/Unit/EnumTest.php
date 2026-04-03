<?php

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Enums\RagStatus;
use App\Enums\RiskStatus;
use App\Enums\RiskType;
use App\Enums\TaskStatus;
use App\Enums\TShirtSize;

test('project status has correct labels and colours', function () {
    expect(ProjectStatus::Draft->label())->toBe('Draft')
        ->and(ProjectStatus::Draft->colour())->toBe('zinc')
        ->and(ProjectStatus::Active->label())->toBe('Active')
        ->and(ProjectStatus::Active->colour())->toBe('green')
        ->and(ProjectStatus::OnHold->label())->toBe('On Hold')
        ->and(ProjectStatus::OnHold->colour())->toBe('amber')
        ->and(ProjectStatus::Completed->label())->toBe('Completed')
        ->and(ProjectStatus::Completed->colour())->toBe('blue')
        ->and(ProjectStatus::Cancelled->label())->toBe('Cancelled')
        ->and(ProjectStatus::Cancelled->colour())->toBe('red');
});

test('rag status has correct labels and colours', function () {
    expect(RagStatus::Red->label())->toBe('Red')
        ->and(RagStatus::Red->colour())->toBe('red')
        ->and(RagStatus::Amber->label())->toBe('Amber')
        ->and(RagStatus::Amber->colour())->toBe('amber')
        ->and(RagStatus::Green->label())->toBe('Green')
        ->and(RagStatus::Green->colour())->toBe('green');
});

test('task status has correct labels and colours', function () {
    expect(TaskStatus::Backlog->label())->toBe('Backlog')
        ->and(TaskStatus::Backlog->colour())->toBe('zinc')
        ->and(TaskStatus::Todo->label())->toBe('Todo')
        ->and(TaskStatus::Todo->colour())->toBe('sky')
        ->and(TaskStatus::InProgress->label())->toBe('In Progress')
        ->and(TaskStatus::InProgress->colour())->toBe('amber')
        ->and(TaskStatus::Done->label())->toBe('Done')
        ->and(TaskStatus::Done->colour())->toBe('green')
        ->and(TaskStatus::Blocked->label())->toBe('Blocked')
        ->and(TaskStatus::Blocked->colour())->toBe('red');
});

test('t-shirt size has correct labels and colours', function () {
    expect(TShirtSize::Small->label())->toBe('Small')
        ->and(TShirtSize::Small->colour())->toBe('green')
        ->and(TShirtSize::Medium->label())->toBe('Medium')
        ->and(TShirtSize::Medium->colour())->toBe('sky')
        ->and(TShirtSize::Large->label())->toBe('Large')
        ->and(TShirtSize::Large->colour())->toBe('amber')
        ->and(TShirtSize::ExtraLarge->label())->toBe('Extra Large')
        ->and(TShirtSize::ExtraLarge->colour())->toBe('red');
});

test('risk status has correct labels and colours', function () {
    expect(RiskStatus::Open->label())->toBe('Open')
        ->and(RiskStatus::Open->colour())->toBe('red')
        ->and(RiskStatus::Mitigating->label())->toBe('Mitigating')
        ->and(RiskStatus::Mitigating->colour())->toBe('amber')
        ->and(RiskStatus::Closed->label())->toBe('Closed')
        ->and(RiskStatus::Closed->colour())->toBe('green');
});

test('risk type has correct labels and colours', function () {
    expect(RiskType::Risk->label())->toBe('Risk')
        ->and(RiskType::Risk->colour())->toBe('amber')
        ->and(RiskType::Issue->label())->toBe('Issue')
        ->and(RiskType::Issue->colour())->toBe('red');
});

test('activity type has correct labels and colours', function () {
    expect(ActivityType::StatusChange->label())->toBe('Status Change')
        ->and(ActivityType::StatusChange->colour())->toBe('sky')
        ->and(ActivityType::Note->label())->toBe('Note')
        ->and(ActivityType::Note->colour())->toBe('blue')
        ->and(ActivityType::Decision->label())->toBe('Decision')
        ->and(ActivityType::Decision->colour())->toBe('violet')
        ->and(ActivityType::Comment->label())->toBe('Comment')
        ->and(ActivityType::Comment->colour())->toBe('blue');
});
