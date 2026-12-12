@extends('layouts.admin')

@section('title', 'Paket & Harga - Hostara Admin')
@section('page_title', 'Paket & Harga Hosting')
@section('page_subtitle', $counts['all'] . ' paket terdaftar di katalog')

@section('content')
    <div
        x-data="{
            createModalOpen: false,
            editModalOpen: false,
            editPlan: {
                id: null,
                name: '',
                slug: '',
                summary: '',
                monthly_price: 0,
                yearly_price: 0,
                websites_limit: '',
                nvme_label: '',
                email_limit: '',
                ssl_label: '',
                backup_label: '',
                highlights_text: '',
                is_recommended: false,
                badge_label: '',
                is_active: true,
                sort_order: 1
            },
            openEdit(plan) {
                this.editPlan = {
                    id: plan.id,
                    name: plan.name,
                    slug: plan.slug,
                    summary: plan.summary,
                    monthly_price: plan.monthly_price,
                    yearly_price: plan.yearly_price,
                    websites_limit: plan.websites_limit,
                    nvme_label: plan.nvme_label,
                    email_limit: plan.email_limit,
                    ssl_label: plan.ssl_label,
                    backup_label: plan.backup_label,
                    highlights_text: (plan.highlights || []).join('\n'),
                    is_recommended: Boolean(plan.is_recommended),
                    badge_label: plan.badge_label || '',
                    is_active: Boolean(plan.is_active),
                    sort_order: plan.sort_order
                };
                this.editModalOpen = true;
            }
        }"
        @keydown.escape.window="createModalOpen = false; editModalOpen = false"
    >
        <div class="flex flex-col gap-4 border-b border-[#E4E7EC] pb-3 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap gap-6" role="tablist" aria-label="Filter status paket">
                @foreach (['all' => 'Semua Paket', 'active' => 'Aktif', 'inactive' => 'Nonaktif'] as $key => $label)
                    <a
                        href="{{ route('admin.plans.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
                        class="border-b-2 pb-3 text-sm transition-colors {{ $status === $key ? 'border-[#7047EB] font-bold text-[#101828]' : 'border-transparent font-medium text-[#475467] hover:text-[#101828]' }}"
                    >
                        {{ $label }} ({{ $counts[$key] }})
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('admin.plans.index') }}" class="flex items-center gap-2">
                    @if ($status !== 'all')
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <label for="plan-search" class="sr-only">Cari paket</label>
                    <input
                        id="plan-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama paket..."
                        class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-3.5 text-sm text-[#101828] focus:border-[#7047EB] focus:outline-none"
                    >
                    <button type="submit" class="inline-flex min-h-[44px] items-center rounded-[10px] border border-[#E4E7EC] bg-[#F8FAFC] px-4 text-sm font-semibold text-[#101828] hover:border-[#7047EB]">
                        Cari
                    </button>
                </form>

                <button
                    type="button"
                    @click="createModalOpen = true"
                    class="btn-primary !min-h-[44px] !px-4 !text-sm"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah Paket</span>
                </button>
            </div>
        </div>

        @if ($plans->isEmpty())
            <div class="mt-6 rounded-[14px] border border-dashed border-[#E4E7EC] bg-[#F8FAFC] p-10 text-center">
                <p class="text-base font-bold text-[#101828]">Tidak ada paket ditemukan</p>
                <p class="mt-1 text-sm text-[#475467]">Tambahkan paket baru atau ubah kata kunci pencarian Anda.</p>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[780px] border-separate border-spacing-y-2.5 text-left text-sm">
                    <thead>
                        <tr class="text-xs font-bold uppercase tracking-wider text-[#475467]">
                            <th class="px-4 py-2">Urutan</th>
                            <th class="px-4 py-2">Paket</th>
                            <th class="px-4 py-2">Harga Bulanan</th>
                            <th class="px-4 py-2">Harga Tahunan</th>
                            <th class="px-4 py-2">Kapasitas</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($plans as $plan)
                            <tr class="group rounded-[12px] bg-white shadow-[0_2px_10px_rgba(16,24,40,0.04)] transition-colors hover:bg-[#7047EB] hover:text-white">
                                <td class="rounded-l-[12px] border-y border-l border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    #{{ $plan->sort_order }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold">{{ $plan->name }}</span>
                                        @if ($plan->is_recommended)
                                            <span class="rounded-md bg-[#F3EFFF] px-2 py-0.5 text-[11px] font-bold text-[#7047EB] group-hover:bg-white">
                                                {{ $plan->badge_label ?: 'Rekomendasi' }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#475467] group-hover:text-white/80">{{ $plan->slug }}</p>
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    Rp{{ number_format($plan->monthly_price, 0, ',', '.') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 font-bold group-hover:border-[#7047EB]">
                                    Rp{{ number_format($plan->yearly_price, 0, ',', '.') }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 text-xs group-hover:border-[#7047EB]">
                                    {{ $plan->websites_limit }} &middot; {{ $plan->nvme_label }} &middot; {{ $plan->email_limit }}
                                </td>
                                <td class="border-y border-[#E4E7EC] px-4 py-4 group-hover:border-[#7047EB]">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold">
                                        <span class="h-2 w-2 rounded-full {{ $plan->is_active ? 'bg-[#15803D]' : 'bg-[#B42318]' }} group-hover:bg-white"></span>
                                        {{ $plan->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="rounded-r-[12px] border-y border-r border-[#E4E7EC] px-4 py-4 text-right group-hover:border-[#7047EB]">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            @click='openEdit(@json($plan))'
                                            class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border border-[#E4E7EC] bg-white px-3 text-xs font-semibold text-[#101828] hover:border-[#7047EB] hover:text-[#7047EB]"
                                        >
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                            <span>Edit</span>
                                        </button>

                                        <form method="POST" action="{{ route('admin.plans.toggle', $plan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E4E7EC] bg-white px-3 text-xs font-semibold {{ $plan->is_active ? 'text-[#B42318]' : 'text-[#15803D]' }} hover:bg-[#F8FAFC]"
                                            >
                                                {{ $plan->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Modal Tambah Paket --}}
        <div
            x-show="createModalOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-plan-title"
            class="hostara-modal-backdrop fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#101828]/70 p-4"
            @click.self="createModalOpen = false"
        >
            <div class="hostara-modal-panel my-8 w-full max-w-[640px] rounded-[16px] bg-white p-6 text-[#101828] shadow-xl">
                <div class="flex items-center justify-between border-b border-[#E4E7EC] pb-4">
                    <h2 id="create-plan-title" class="text-lg font-bold">Tambah Paket Hosting</h2>
                    <button type="button" @click="createModalOpen = false" aria-label="Tutup dialog" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#475467]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.plans.store') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="create-name" class="mb-1 block text-xs font-bold text-[#101828]">Nama Paket</label>
                        <input id="create-name" name="name" type="text" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-slug" class="mb-1 block text-xs font-bold text-[#101828]">Slug</label>
                        <input id="create-slug" name="slug" type="text" placeholder="otomatis dari nama jika kosong" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="create-summary" class="mb-1 block text-xs font-bold text-[#101828]">Deskripsi Singkat</label>
                        <input id="create-summary" name="summary" type="text" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-monthly" class="mb-1 block text-xs font-bold text-[#101828]">Harga Bulanan (IDR)</label>
                        <input id="create-monthly" name="monthly_price" type="number" min="0" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-yearly" class="mb-1 block text-xs font-bold text-[#101828]">Harga Tahunan (IDR)</label>
                        <input id="create-yearly" name="yearly_price" type="number" min="0" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-websites" class="mb-1 block text-xs font-bold text-[#101828]">Kuota Website</label>
                        <input id="create-websites" name="websites_limit" type="text" required placeholder="Contoh: 5 Website" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-nvme" class="mb-1 block text-xs font-bold text-[#101828]">NVMe Storage</label>
                        <input id="create-nvme" name="nvme_label" type="text" required placeholder="Contoh: 10 GB NVMe" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-email" class="mb-1 block text-xs font-bold text-[#101828]">Akun Email</label>
                        <input id="create-email" name="email_limit" type="text" required placeholder="Contoh: 10 Akun Email" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-ssl" class="mb-1 block text-xs font-bold text-[#101828]">SSL</label>
                        <input id="create-ssl" name="ssl_label" type="text" required value="Ya (SSL Standar)" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-backup" class="mb-1 block text-xs font-bold text-[#101828]">Backup</label>
                        <input id="create-backup" name="backup_label" type="text" required value="Ya (Terjadwal)" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="create-order" class="mb-1 block text-xs font-bold text-[#101828]">Urutan Tampil</label>
                        <input id="create-order" name="sort_order" type="number" min="0" value="{{ $counts['all'] + 1 }}" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="create-highlights" class="mb-1 block text-xs font-bold text-[#101828]">Daftar Fitur (1 baris per poin)</label>
                        <textarea id="create-highlights" name="highlights_text" rows="3" class="w-full rounded-[10px] border border-[#E4E7EC] p-3 text-sm"></textarea>
                    </div>
                    <div class="flex items-center gap-6 sm:col-span-2">
                        <label class="flex items-center gap-2 text-sm font-medium">
                            <input type="checkbox" name="is_recommended" value="1" class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                            <span>Tandai Rekomendasi</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium">
                            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                            <span>Aktif di Landing Page</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-[#E4E7EC] pt-4 sm:col-span-2">
                        <button type="button" @click="createModalOpen = false" class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-4 text-sm font-semibold">Batal</button>
                        <button type="submit" class="btn-primary !min-h-[44px] !px-5 !text-sm">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Paket --}}
        <div
            x-show="editModalOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="edit-plan-title"
            class="hostara-modal-backdrop fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#101828]/70 p-4"
            @click.self="editModalOpen = false"
        >
            <div class="hostara-modal-panel my-8 w-full max-w-[640px] rounded-[16px] bg-white p-6 text-[#101828] shadow-xl">
                <div class="flex items-center justify-between border-b border-[#E4E7EC] pb-4">
                    <h2 id="edit-plan-title" class="text-lg font-bold">Edit Paket & Harga: <span x-text="editPlan.name"></span></h2>
                    <button type="button" @click="editModalOpen = false" aria-label="Tutup dialog" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#E4E7EC] text-[#475467]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form method="POST" :action="'/admin/plans/' + editPlan.id" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="edit-name" class="mb-1 block text-xs font-bold text-[#101828]">Nama Paket</label>
                        <input id="edit-name" name="name" type="text" x-model="editPlan.name" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-slug" class="mb-1 block text-xs font-bold text-[#101828]">Slug</label>
                        <input id="edit-slug" name="slug" type="text" x-model="editPlan.slug" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="edit-summary" class="mb-1 block text-xs font-bold text-[#101828]">Deskripsi Singkat</label>
                        <input id="edit-summary" name="summary" type="text" x-model="editPlan.summary" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-monthly" class="mb-1 block text-xs font-bold text-[#101828]">Harga Bulanan (IDR)</label>
                        <input id="edit-monthly" name="monthly_price" type="number" min="0" x-model="editPlan.monthly_price" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-yearly" class="mb-1 block text-xs font-bold text-[#101828]">Harga Tahunan (IDR)</label>
                        <input id="edit-yearly" name="yearly_price" type="number" min="0" x-model="editPlan.yearly_price" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-websites" class="mb-1 block text-xs font-bold text-[#101828]">Kuota Website</label>
                        <input id="edit-websites" name="websites_limit" type="text" x-model="editPlan.websites_limit" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-nvme" class="mb-1 block text-xs font-bold text-[#101828]">NVMe Storage</label>
                        <input id="edit-nvme" name="nvme_label" type="text" x-model="editPlan.nvme_label" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-email" class="mb-1 block text-xs font-bold text-[#101828]">Akun Email</label>
                        <input id="edit-email" name="email_limit" type="text" x-model="editPlan.email_limit" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-ssl" class="mb-1 block text-xs font-bold text-[#101828]">SSL</label>
                        <input id="edit-ssl" name="ssl_label" type="text" x-model="editPlan.ssl_label" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-backup" class="mb-1 block text-xs font-bold text-[#101828]">Backup</label>
                        <input id="edit-backup" name="backup_label" type="text" x-model="editPlan.backup_label" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div>
                        <label for="edit-order" class="mb-1 block text-xs font-bold text-[#101828]">Urutan Tampil</label>
                        <input id="edit-order" name="sort_order" type="number" min="0" x-model="editPlan.sort_order" required class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="edit-badge" class="mb-1 block text-xs font-bold text-[#101828]">Label Badge (opsional)</label>
                        <input id="edit-badge" name="badge_label" type="text" x-model="editPlan.badge_label" placeholder="Rekomendasi" class="min-h-[44px] w-full rounded-[10px] border border-[#E4E7EC] px-3 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="edit-highlights" class="mb-1 block text-xs font-bold text-[#101828]">Daftar Fitur (1 baris per poin)</label>
                        <textarea id="edit-highlights" name="highlights_text" rows="3" x-model="editPlan.highlights_text" class="w-full rounded-[10px] border border-[#E4E7EC] p-3 text-sm"></textarea>
                    </div>
                    <div class="flex items-center gap-6 sm:col-span-2">
                        <label class="flex items-center gap-2 text-sm font-medium">
                            <input type="checkbox" name="is_recommended" value="1" x-model="editPlan.is_recommended" class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                            <span>Tandai Rekomendasi</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium">
                            <input type="checkbox" name="is_active" value="1" x-model="editPlan.is_active" class="h-4 w-4 rounded border-[#E4E7EC] text-[#7047EB]">
                            <span>Aktif di Landing Page</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-[#E4E7EC] pt-4 sm:col-span-2">
                        <button type="button" @click="editModalOpen = false" class="min-h-[44px] rounded-[10px] border border-[#E4E7EC] px-4 text-sm font-semibold">Batal</button>
                        <button type="submit" class="btn-primary !min-h-[44px] !px-5 !text-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
