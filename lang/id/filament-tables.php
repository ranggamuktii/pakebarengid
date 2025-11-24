<?php

return [
    'columns' => [
        'text' => ['more_list_items' => 'dan :count lagi'],
    ],
    'fields' => [
        'bulk_select_page' => ['label' => 'Pilih semua item untuk aksi massal.'],
        'bulk_select_record' => ['label' => 'Pilih item :key untuk aksi massal.'],
        'bulk_select_group' => ['label' => 'Pilih grup :title untuk aksi massal.'],
        'search' => ['label' => 'Cari', 'placeholder' => 'Cari', 'indicator' => 'Cari'],
    ],
    'summary' => [
        'heading' => 'Ringkasan',
        'subheadings' => [
            'all' => 'Semua :label',
            'group' => 'Ringkasan :group',
            'page' => 'Halaman ini',
        ],
        'summarizers' => [
            'average' => ['label' => 'Rata-rata'],
            'count' => ['label' => 'Jumlah'],
            'sum' => ['label' => 'Total'],
        ],
    ],
    'actions' => [
        'disable_reordering' => ['label' => 'Selesai mengurutkan'],
        'enable_reordering' => ['label' => 'Urutkan'],
        'filter' => ['label' => 'Filter'],
        'group' => ['label' => 'Grup'],
        'open_bulk_actions' => ['label' => 'Aksi massal'],
        'toggle_columns' => ['label' => 'Kolom'],
    ],
    'empty' => [
        'heading' => 'Tidak ada :model',
        'description' => 'Buat :model untuk memulai.',
    ],
    'filters' => [
        'actions' => [
            'remove' => ['label' => 'Hapus filter'],
            'remove_all' => ['label' => 'Hapus semua filter', 'tooltip' => 'Hapus semua filter'],
            'reset' => ['label' => 'Reset'],
        ],
        'heading' => 'Filter',
        'indicator' => 'Filter aktif',
        'multi_select' => [
            'placeholder' => 'Semua',
        ],
        'select' => [
            'placeholder' => 'Semua',
        ],
        'trashed' => [
            'label' => 'Data terhapus',
            'only_trashed' => 'Hanya yang terhapus',
            'with_trashed' => 'Dengan yang terhapus',
            'without_trashed' => 'Tanpa yang terhapus',
        ],
    ],
    'grouping' => [
        'fields' => [
            'group' => ['label' => 'Kelompokkan berdasarkan', 'placeholder' => 'Kelompokkan berdasarkan'],
        ],
    ],
    'reorder_indicator' => 'Seret untuk mengurutkan.',
    'selection_indicator' => [
        'selected_count' => '1 item terpilih|:count item terpilih',
        'actions' => [
            'select_all' => ['label' => 'Pilih semua :count'],
            'deselect_all' => ['label' => 'Batal pilih semua'],
        ],
    ],
    'sorting' => [
        'fields' => [
            'column' => ['label' => 'Urutkan berdasarkan'],
            'direction' => [
                'label' => 'Arah urutan',
                'options' => [
                    'asc' => 'Naik',
                    'desc' => 'Turun',
                ],
            ],
        ],
    ],
];
