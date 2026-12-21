<?php

use kartik\export\ExportMenu;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;

$stats = $report['stats'];
$exportRows = [];
foreach ($report['typeRows'] as $row) {
    $exportRows[] = [
        'rekap' => 'Per jenis kegiatan',
        'tahun' => $selectedYear === null ? 'Semua tahun' : $selectedYear,
        'jenis_kegiatan' => $row['jenis_kegiatan'] ?: '—',
        'bujk' => (int) $row['bujk'],
        'masyarakat' => (int) $row['masyarakat'],
        'kegiatan' => (int) $row['kegiatan'],
        'keikutsertaan' => (int) $row['keikutsertaan'],
    ];
}
foreach ($report['rows'] as $row) {
    $exportRows[] = [
        'rekap' => 'Per tahun',
        'tahun' => $row['tahun'],
        'jenis_kegiatan' => 'Semua jenis kegiatan',
        'bujk' => (int) $row['bujk'],
        'masyarakat' => (int) $row['masyarakat'],
        'kegiatan' => (int) $row['kegiatan'],
        'keikutsertaan' => (int) $row['keikutsertaan'],
    ];
}
$exportProvider = new ArrayDataProvider(['allModels' => $exportRows, 'pagination' => false]);
$excelExportConfig = [
    ExportMenu::FORMAT_HTML => false,
    ExportMenu::FORMAT_CSV => false,
    ExportMenu::FORMAT_TEXT => false,
    ExportMenu::FORMAT_PDF => false,
    ExportMenu::FORMAT_EXCEL => false,
    ExportMenu::FORMAT_EXCEL_X => [
        'label' => 'Export Excel',
        'icon' => 'fas fa-file-excel',
        'filename' => 'rekap-pembinaan',
        'options' => ['tag' => false],
        'linkOptions' => ['class' => 'btn btn-outline-success'],
    ],
];
?>
<section class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="mb-0">Rekapitulasi Pembinaan</h3>
        <?= ExportMenu::widget([
            'dataProvider' => $exportProvider,
            'columns' => [
                ['attribute' => 'rekap', 'label' => 'Jenis rekap'],
                ['attribute' => 'tahun', 'label' => 'Tahun'],
                ['attribute' => 'jenis_kegiatan', 'label' => 'Jenis kegiatan'],
                ['attribute' => 'bujk', 'label' => 'BUJK dibina'],
                ['attribute' => 'masyarakat', 'label' => 'Masyarakat dibina'],
                ['attribute' => 'kegiatan', 'label' => 'Kegiatan'],
                ['attribute' => 'keikutsertaan', 'label' => 'Keikutsertaan'],
            ],
            'asDropdown' => false,
            'showColumnSelector' => false,
            'exportType' => ExportMenu::FORMAT_EXCEL_X,
            'exportConfig' => $excelExportConfig,
        ]) ?>
    </div>
    <div class="card-body">
        <?= Html::beginForm($filterRoute, 'get', ['class' => 'row g-2 mb-4']) ?>
            <div class="col-md-4"><?= Html::dropDownList('tahun', $selectedYear, array_combine($report['years'], $report['years']) ?: [], ['class' => 'form-select', 'prompt' => 'Semua tahun']) ?></div>
            <div class="col-md-4"><?= Html::dropDownList('jenis', $selectedType, $typeOptions, ['class' => 'form-select', 'prompt' => 'Semua jenis kegiatan']) ?></div>
            <div class="col-md-3"><button class="btn btn-outline-primary">Terapkan</button></div>
        <?= Html::endForm() ?>
        <div class="row g-3 mb-4">
            <?php foreach (['bujk' => 'BUJK unik', 'masyarakat' => 'Masyarakat unik', 'kegiatan' => 'Kegiatan', 'keikutsertaan' => 'Keikutsertaan'] as $key => $label): ?>
                <div class="col-sm-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-muted small"><?= Html::encode($label) ?></div><div class="fs-3 fw-semibold"><?= number_format($stats[$key], 0, ',', '.') ?></div></div></div></div>
            <?php endforeach; ?>
        </div>
        <h4 class="mt-4">Rekap per Jenis Kegiatan</h4>
        <div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>Jenis kegiatan</th><th>BUJK dibina</th><th>Masyarakat dibina</th><th>Kegiatan</th><th>Keikutsertaan</th></tr></thead><tbody>
            <?php foreach ($report['typeRows'] as $row): ?><tr>
                <td><?= Html::encode($row['jenis_kegiatan']) ?></td><td><?= number_format((int) $row['bujk'], 0, ',', '.') ?></td>
                <td><?= number_format((int) $row['masyarakat'], 0, ',', '.') ?></td><td><?= number_format((int) $row['kegiatan'], 0, ',', '.') ?></td>
                <td><?= number_format((int) $row['keikutsertaan'], 0, ',', '.') ?></td>
            </tr><?php endforeach; ?>
            <?php if (!$report['typeRows']): ?><tr><td colspan="5" class="text-muted">Belum ada data untuk jenis kegiatan ini.</td></tr><?php endif; ?>
        </tbody></table></div>
        <h4 class="mt-4">Rekap per Tahun</h4>
        <div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>Tahun</th><th>BUJK dibina</th><th>Masyarakat dibina</th><th>Kegiatan</th><th>Keikutsertaan</th></tr></thead><tbody>
            <?php foreach ($report['rows'] as $row): ?><tr>
                <td><?= Html::encode($row['tahun']) ?></td><td><?= number_format((int) $row['bujk'], 0, ',', '.') ?></td>
                <td><?= number_format((int) $row['masyarakat'], 0, ',', '.') ?></td><td><?= number_format((int) $row['kegiatan'], 0, ',', '.') ?></td>
                <td><?= number_format((int) $row['keikutsertaan'], 0, ',', '.') ?></td>
            </tr><?php endforeach; ?>
            <?php if (!$report['rows']): ?><tr><td colspan="5" class="text-muted">Belum ada kegiatan.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
</section>
