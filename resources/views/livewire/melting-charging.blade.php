<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Melting Charging</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Melting</a></li>
                            <li class="breadcrumb-item active">Melting Charging</li>
                        </ol>
                    </div>
                </div>

                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type-="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type-="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="card mb-3">
                    <div id="filterHeader"
                        class="card-header bg-light d-flex align-items-center justify-content-between">
                        <h5 class="font-size-14 mb-0"><i class="ri-filter-2-line mr-1"></i> Filter Data</h5>
                        <i id="filterIcon" class="ri-subtract-line" style="cursor: pointer;"></i>
                    </div>
                    <div id="filterCollapse" class="show">
                        <div class="card-body">
                            <div class="row align-items-end">
                                <div class="col-xl-6 col-lg-6" wire:ignore>
                                    <div class="form-group mb-2">
                                        <label>Process Date</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="filterDate"
                                                data-date-format="yyyy-mm-dd"
                                                data-date-autoclose="true" placeholder="yyyy-mm-dd"
                                            value="{{ $filterDate }}"> <div class="input-group-append">
                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6" wire:ignore>
                                    <div class="form-group mb-2">
                                        <label class="form-label mb-1">Shift</label>
                                        <select id="shiftSelect" class="form-control select2"
                                            data-placeholder="Select shift" style="width:100%;">
                                            <option value=""></option>
                                            <option value="D">D</option>
                                            <option value="S">S</option>
                                            <option value="N">N</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex flex-wrap mt-1">
                                        <button wire:click="search" type="button" class="btn btn-primary btn-sm mr-2 mb-2">
                                            <i class="ri-search-line mr-1"></i> Search
                                        </button>
                                        <button wire:click="resetFilters" type="button"
                                            class="btn btn-outline-primary btn-sm mr-2 mb-2">
                                            <i class="ri-refresh-line mr-1"></i> Refresh Filter
                                        </button>
                                        <button id="btnExport" type="button"
                                            class="btn btn-outline-success btn-sm mb-2">
                                            <i class="ri-file-excel-2-line mr-1"></i> Export Excel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body shadow-lg">
                        
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                           <button wire:click="openAddModal" type="button" class="btn btn-success btn-sm">
                                <i class="ri-add-line"></i> Add Data
                           </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered text-center" style="min-width: 1800px;">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120px;">Actions</th>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120px;">Process Date</th>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120x;">Shift</th>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120px;">Operator</th>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120px;">Furnance</th>
                                        <th class="text-center align-middle" rowspan="2" style="min-width:120px;">Jenis Charge</th>
                                        <th colspan="3" class="text-center">JENIS RS</th>
                                        <th colspan="8" class="text-center">KG Steel Scrap</th>
                                        <th colspan="3" class="text-center">KG RS</th>
                                    </tr>
                                    <tr>
                                        <th class="text-uppercase" style="min-width: 100px;">Agari</th>
                                        <th class="text-uppercase" style="min-width: 100px;">NGProd</th>
                                        <th class="text-uppercase" style="min-width: 100px;">RS Ace</th>
                                        <th class="text-uppercase" style="min-width: 100px;">CHD</th>
                                        <th class="text-uppercase" style="min-width: 100px;">ITF</th>
                                        <th class="text-uppercase" style="min-width: 100px;">NGCHD</th>
                                        <th class="text-uppercase" style="min-width: 100px;">Shredded</th>
                                        <th class="text-uppercase" style="min-width: 100px;">Shredded Yamanaka</th>
                                        <th class="text-uppercase" style="min-width: 100px;">SSGM</th>
                                        <th class="text-uppercase" style="min-width: 100px;">SS Lokal</th>
                                        <th class="text-uppercase" style="min-width: 100px;">Yamanaka</th>
                                        <th class="text-uppercase" style="min-width: 100px;">BRC</th>
                                        <th class="text-uppercase" style="min-width: 100px;">Gatting</th>
                                        <th class="text-uppercase" style="min-width: 100px;">Ingot</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($charges as $charge)
                                        <tr wire:key="charge-{{ $charge->id }}">
                                            <td>
                                                <button wire:click="editCharge({{ $charge->id }})" class="btn btn-outline-warning btn-sm mb-2 mr-2">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button 
                                                    wire:click="deleteCharge({{ $charge->id }})" 
                                                    wire:confirm="Yakin mau hapus data ini?"
                                                    class="btn btn-outline-danger btn-sm mb-2">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($charge->process_date)->format('Y-m-d') }}</td>
                                            <td>{{ $charge->shift }}</td>
                                            <td>{{ $charge->operator }}</td>
                                            <td>{{ $charge->furnance }}</td>
                                            <td>{{ $charge->jenis_charge }}</td>
                                            <td>{{ $charge->agari }}</td>
                                            <td>{{ $charge->ngprod }}</td>
                                            <td>{{ $charge->rs_ace }}</td>
                                            <td>{{ $charge->chd }}</td>
                                            <td>{{ $charge->itf }}</td>
                                            <td>{{ $charge->ngchd }}</td>
                                            <td>{{ $charge->shredded }}</td>
                                            <td>{{ $charge->shredded_yamanaka }}</td>
                                            <td>{{ $charge->ssgm }}</td>
                                            <td>{{ $charge->sslokal }}</td>
                                            <td>{{ $charge->yamanaka }}</td>
                                            <td>{{ $charge->brc }}</td>
                                            <td>{{ $charge->gatting }}</td>
                                            <td>{{ $charge->ingot }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="20" class="text-center">
                                                No data found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $charges->links() }}
                        </div>

                    </div>
                </div>
                
            </div>
        </div>
    </div>
    
    <div 
        class="modal fade @if($showAddModal) show d-block @endif" 
        id="modal-melting-charging" 
        tabindex="-1" 
        role="dialog" 
        aria-hidden="true"
        style="@if($showAddModal) display: block; padding-right: 17px; @else display: none; @endif"
        >
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            
            <form wire:submit="saveCharge" class="modal-content" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="mcModalLabel">
                        @if($editingChargeId)
                            Edit Melting Charge Data
                        @else
                            Add Melting Charge Data
                        @endif
                    </h5>
                    <button wire:click="closeAddModal" type="button" class="close" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <p><strong>Oops! Ada kesalahan:</strong></p>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="card mb-3">
                        <div class="card-header bg-light">Info Utama</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3" wire:ignore>
                                    <label class="form-label mb-1">Process Date</label>
                                    <div class="input-group">
                                        <input wire:model="newCharge.process_date" 
                                               type="text" class="form-control" id="modalDate"
                                               data-date-format="yyyy-mm-dd"
                                               data-date-autoclose="true" placeholder="yyyy-mm-dd">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3" wire:ignore>
                                    <label class="form-label mb-1">Shift</label>
                                    <select wire:model="newCharge.shift" 
                                            class="form-control select2" id="modalShift"
                                            data-placeholder="Select shift" style="width:100%;">
                                        <option value="">Select shift</option>
                                        <option value="D">D</option>
                                        <option value="S">S</option>
                                        <option value="N">N</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-1">Operator</label>
                                    <input wire:model="newCharge.operator" type="text" class="form-control" placeholder="Input operator">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-1">Furnance</label>
                                    <input wire:model="newCharge.furnance" type="text" class="form-control" placeholder="Input furnance">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label mb-1">Jenis Charge</label>
                                    <input wire:model="newCharge.jenis_charge" type="text" class="form-control" placeholder="Input jenis charge">
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs mb-3" role="tablist">
                        @foreach($materialTabs as $key => $tab)
                            <li class="nav-item" wire:key="tab-nav-{{ $key }}">
                                <a class="nav-link @if($activeTab == $key) active @endif"
                                    wire:click.prevent="setActiveTab('{{ $key }}')"
                                    href="#" role="tab">
                                    <i class="{{ $tab['icon'] }} mr-1"></i> {{ $tab['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @foreach($materialTabs as $key => $tab)
                            <div class="tab-pane fade @if($activeTab == $key) show active @endif"
                                id="tab-{{ $key }}" role="tabpanel" wire:key="tab-pane-{{ $key }}">
                                <div class="card mb-0"> 
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($tab['fields'] as $material)
                                                <div class="col-md-4 mb-3" wire:key="field-{{ $material }}">
                                                    <label class="mb-1 text-uppercase">{{ str_replace('_', ' ', $material) }}</label>
                                                    <input 
                                                        wire:model="newCharge.{{ $material }}"
                                                        type="number" class="form-control"
                                                        placeholder="Input {{ $material }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-end">
                    <button wire:click="closeAddModal" type="button" class="btn btn-outline-secondary mr-2">
                        <i class="ri-close-line me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="ri-checkbox-circle-line me-1"></i> 
                        @if($editingChargeId)
                            Update Data
                        @else
                            Submit Data
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($showAddModal)
        <div class="modal-backdrop fade show"></div>
    @endif
    
</div>

@push('scripts')
<script src="{{ asset('assets/js/meltingcharging.js') }}"></script>

<script>
    document.addEventListener('livewire:navigated', () => {
        
        // --- INISIALISASI SEMUA PLUGIN ---
        const $modal = $('#modal-melting-charging');
        
        initMyDatepicker('#filterDate');
        initMySelect2('#shiftSelect');
        initMyDatepicker('#modalDate', { container: $modal });
        initMySelect2('#modalShift', { dropdownParent: $modal.find('.modal-content') });
        
        // [BARU] Panggil fungsi collapse filter
        initFilterCollapse();


        // ======================================================
        // "LEM" UNTUK FILTER HALAMAN
        // ======================================================
        $('#filterDate').on('changeDate', function(e) {
            @this.set('filterDate', e.format('yyyy-mm-dd'));
        });
        $('#shiftSelect').on('change', function(e) {
            @this.set('shift', $(this).val());
        });

        // ======================================================
        // "LEM" UNTUK MODAL
        // ======================================================
        $('#modalDate').on('changeDate', function(e) {
            @this.set('newCharge.process_date', e.format('yyyy-mm-dd'));
        });
        $('#modalShift').on('change', function(e) {
            @this.set('newCharge.shift', $(this).val());
        });

        // ======================================================
        // SINKRONISASI PHP -> JS
        // ======================================================
        Livewire.hook('element.init', () => {
             let filterDateVal = @js($filterDate);
             let shiftVal = @js($shift);
             let modalDateVal = @js($newCharge['process_date'] ?? null);
             let modalShiftVal = @js($newCharge['shift'] ?? null);

             // Update Filter Halaman
             $('#filterDate').datepicker('update', filterDateVal);
             $('#shiftSelect').val(shiftVal).trigger('change');
             
             // Update Modal
             $('#modalDate').datepicker('update', modalDateVal);
             $('#modalShift').val(modalShiftVal).trigger('change');
        });

        // Reset plugin modal saat modal ditutup
        $modal.on('hidden.bs.modal', function () {
            @this.call('closeAddModal'); // Panggil fungsi close di PHP
        });
        
    });
</script>
@endpush