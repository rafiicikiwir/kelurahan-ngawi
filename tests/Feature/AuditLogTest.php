<?php

use App\Models\ActivityLog;
use App\Models\Agama;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('membuat, mengubah, dan menghapus model inti tercatat di activity log', function () {
    $agama = Agama::query()->create(['nama' => 'Kristen Protestan']);

    expect(ActivityLog::query()->where('subject_id', $agama->id)->where('log_name', 'dibuat')->exists())->toBeTrue();

    $agama->update(['nama' => 'Kristen']);

    $logUbah = ActivityLog::query()->where('subject_id', $agama->id)->where('log_name', 'diubah')->first();

    expect($logUbah)->not->toBeNull()
        ->and($logUbah->properties['sebelum']['nama'])->toBe('Kristen Protestan')
        ->and($logUbah->properties['sesudah']['nama'])->toBe('Kristen');

    $id = $agama->id;
    $agama->delete();

    expect(ActivityLog::query()->where('subject_id', $id)->where('log_name', 'dihapus')->exists())->toBeTrue();
});
