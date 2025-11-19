<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Carbon\Carbon;
use App\Models\MeltingCharge;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Melting Charging')]
class MeltingCharging extends Component
{
    use WithPagination;

    // --- PROPERTI FILTER (PENDING) ---
    // Properti ini di-update oleh Datepicker & Select2
    public $filterDate;
    public $shift;

    // --- PROPERTI FILTER (AKTIF) ---
    // Properti ini HANYA di-update saat tombol "Search" diklik
    // dan digunakan untuk query database.
    public $searchDate;
    public $searchShift;

    // --- Properti Modal ---
    public $showAddModal = false;
    public $newCharge = [];
    public $activeTab = 'jenis_rs';
    public $editingChargeId = null;

    public $materialTabs = [
        'jenis_rs' => [
            'label' => 'Jenis RS',
            'icon' => 'ri-recycle-line',
            'fields' => ['agari', 'ngprod', 'rs_ace']
        ],
        'steel_scrap' => [
            'label' => 'KG Steel Scrap',
            'icon' => 'ri-scales-line',
            'fields' => ['chd', 'itf', 'ngchd', 'shredded', 'shredded_yamanaka', 'ssgm', 'sslokal', 'yamanaka']
        ],
        'kg_rs' => [
            'label' => 'KG RS',
            'icon' => 'ri-inbox-line',
            'fields' => ['brc', 'gatting', 'ingot']
        ]
    ];

    /**
     * [INI JAWABANNYA]
     * mount() berjalan 1x saat halaman dimuat.
     * Kita set filter input DAN filter query ke hari ini.
     */
    public function mount()
    {
        // 1. Set nilai untuk input filter (yang dilihat user)
        $this->filterDate = Carbon::now()->format('Y-m-d');
        $this->shift = null; 

        // 2. Set nilai untuk query database (filter aktif)
        // Ini membuat tabel langsung memuat data hari ini.
        $this->searchDate = $this->filterDate;
        $this->searchShift = $this->shift;
    }
    
    /**
     * Ini adalah TRIGGER UTAMA saat user klik "Search"
     */
    public function search()
    {
        // Salin nilai "pending" dari input ke nilai "aktif" untuk query
        $this->searchDate = $this->filterDate;
        $this->searchShift = $this->shift;
        
        $this->resetPage(); // Reset pagination
    }

    /**
     * Reset filter kembali ke default (hari ini)
     */
    public function resetFilters()
    {
        $this->mount(); // Set filter PENDING kembali ke default
        $this->search(); // Set filter AKTIF kembali ke default
    }
    
    // --- FUNGSI MODAL ---

    public function openAddModal()
    {
        $this->resetErrorBag();
        $this->editingChargeId = null;
        
        $this->newCharge = [
            'process_date' => $this->filterDate, // Mengambil dari filter
            'shift' => $this->shift,             // Mengambil dari filter
            'operator' => '',
            'furnance' => '',
            'jenis_charge' => '',
        ];

        foreach ($this->materialTabs as $tab) {
            foreach ($tab['fields'] as $material) {
                $this->newCharge[$material] = null; 
            }
        }
        
        $this->activeTab = 'jenis_rs';
        $this->showAddModal = true;
    }

    public function closeAddModal()
    {
        $this->showAddModal = false;
    }

    public function editCharge($id)
    {
        $this->resetErrorBag();
        $charge = MeltingCharge::find($id);

        if ($charge) {
            $this->newCharge = $charge->toArray(); 
            $this->editingChargeId = $id;
            $this->activeTab = 'jenis_rs';
            $this->showAddModal = true;
        }
    }

    public function deleteCharge($id)
    {
        try {
            MeltingCharge::find($id)->delete();
            session()->flash('message', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus data.');
        }
    }

    public function saveCharge()
    {
        $validationRules = [
            'newCharge.process_date' => 'required|date',
            'newCharge.shift'        => 'required|string|max:10',
            'newCharge.operator'     => 'required|string|max:255',
            'newCharge.furnance'     => 'required|string|max:255',
            'newCharge.jenis_charge' => 'nullable|string|max:255',
        ];

        foreach ($this->materialTabs as $tab) {
            foreach ($tab['fields'] as $material) {
                $validationRules['newCharge.' . $material] = 'nullable|numeric|min:0'; 
            }
        }
        $this->validate($validationRules);

        $saveData = $this->newCharge;
        foreach ($this->materialTabs as $tab) {
            foreach ($tab['fields'] as $material) {
                if (empty($saveData[$material])) {
                    $saveData[$material] = 0;
                }
            }
        }

        try {
            if ($this->editingChargeId) {
                $charge = MeltingCharge::find($this->editingChargeId);
                $charge->update($saveData);
                session()->flash('message', 'Data berhasil di-update!');
            } else {
                MeltingCharge::create($saveData);
                session()->flash('message', 'Data Melting Charge berhasil disimpan!');
            }

            $this->closeAddModal();

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function setActiveTab($tabName)
    {
        $this->activeTab = $tabName;
    }
    
    /**
     * FUNGSI RENDER
     */
    public function render()
    {
        // Query menggunakan $searchDate dan $searchShift
        // Saat pertama kali load, $searchDate = hari ini
        $charges = MeltingCharge::query()
            ->when($this->searchDate, fn($query) => $query->where('process_date', $this->searchDate))
            ->when($this->searchShift, fn($query) => $query->where('shift', $this->searchShift))
            ->orderBy('process_date', 'desc')
            ->paginate(10); 

        return view('livewire.melting-charging', [
            'charges' => $charges
        ]);
    }
}