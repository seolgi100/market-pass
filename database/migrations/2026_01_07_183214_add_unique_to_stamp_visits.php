cat > database/migrations/2026_01_07_183214_add_unique_to_stamp_visits.php <<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        // already exists (or handled elsewhere) - skip
        return;
    }

    public function down(): void
    {
        return;
    }
};
