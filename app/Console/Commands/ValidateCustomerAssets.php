<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\CustomerAssetValidator;
use Illuminate\Console\Command;

class ValidateCustomerAssets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assets:validate
        {--products-dir= : Custom directory for product 2D images}
        {--brand-dir= : Custom directory for brand vector logo (.svg/.ai)}
        {--models-dir= : Custom directory for 3D models (.glb)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validasi kesiapan aset 2D (depan/belakang transparan), logo vektor (.svg/.ai), dan model 3D (.glb) SPTRDITZ';

    public function __construct(private readonly CustomerAssetValidator $validator)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $report = $this->validator->validateAll(
            brandDirectory: $this->option('brand-dir') ?: null,
            modelsDirectory: $this->option('models-dir') ?: null,
            productsDirectory: $this->option('products-dir') ?: null,
        );

        $this->newLine();
        $this->info('=== VALIDASI ASET 2D/3D CUSTOMER SPTRDITZ ===');
        $this->newLine();

        // 1. Produk 2D Depan & Belakang
        $this->line($this->formatChecklistHeader(
            '1. Foto Produk Depan & Belakang Transparan (.png/.webp)',
            $report['products']['passed']
        ));

        foreach ($report['products']['items'] as $item) {
            $badge = $item['passed'] ? '<fg=green>PASS</>' : '<fg=red>FAIL</>';
            $this->line("   [{$badge}] {$item['product']} ({$item['slug']})");

            foreach ($item['errors'] as $error) {
                $this->line("          <fg=red>- ERROR:</> {$error}");
            }

            foreach ($item['warnings'] as $warning) {
                $this->line("          <fg=yellow>- WARN:</> {$warning}");
            }
        }

        $this->newLine();

        // 2. Logo Vektor
        $this->line($this->formatChecklistHeader(
            '2. Logo SPTRDITZ Vektor (.svg/.ai) untuk 3D Chrome Hero',
            $report['brand_logo']['passed']
        ));

        if ($report['brand_logo']['files'] !== []) {
            $this->line('   File ditemukan: '.implode(', ', $report['brand_logo']['files']));
        }

        foreach ($report['brand_logo']['errors'] as $error) {
            $this->line("   <fg=red>- ERROR:</> {$error}");
        }

        foreach ($report['brand_logo']['warnings'] as $warning) {
            $this->line("   <fg=yellow>- WARN:</> {$warning}");
        }

        $this->newLine();

        // 3. Model 3D (.glb)
        $this->line($this->formatChecklistHeader(
            '3. Model 3D Flagship Drop 01 (.glb) untuk Scrollytelling & 3D Viewer',
            $report['models_3d']['passed']
        ));

        foreach ($report['models_3d']['files'] as $model) {
            $dracoLabel = $model['draco'] ? 'Draco' : 'Uncompressed';
            $this->line("   <fg=green>- OK:</> {$model['file']} ({$model['size_kb']} KB, {$model['meshes']} mesh, {$dracoLabel})");
        }

        foreach ($report['models_3d']['errors'] as $error) {
            $this->line("   <fg=red>- ERROR:</> {$error}");
        }

        foreach ($report['models_3d']['warnings'] as $warning) {
            $this->line("   <fg=yellow>- WARN:</> {$warning}");
        }

        $this->newLine();

        if ($report['passed']) {
            $this->info('HASIL: SEMUA ASET 2D/3D LOLOS VALIDASI.');

            return self::SUCCESS;
        }

        $this->error('HASIL: VALIDASI BELUM LOLOS. Lengkapi aset yang bertanda FAIL di atas.');

        return self::FAILURE;
    }

    private function formatChecklistHeader(string $title, bool $passed): string
    {
        $mark = $passed ? '<fg=green>[x]</>' : '<fg=red>[ ]</>';

        return "{$mark} {$title}";
    }
}
