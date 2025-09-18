<?php

namespace App\Livewire;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class KategoriComponent extends Component
{
    use WithPagination, WithoutUrlPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap';
    public $nama, $id, $deskripsi, $cari;
    public function render()
    {
        if ($this->cari != '') {
            $data['kategori'] = Kategori::where('nama', 'like', '%' . $this->cari . '%')->paginate(5);
        } else {
            $data['kategori'] = Kategori::paginate(5);
        }
        $layout['title'] = 'Kelola Kategori Buku';
        return view('livewire.kategori-component', $data)->layoutData($layout);
    }

    public function store()
    {
        $this->validate(
            [
                'nama' => 'required',
                'deskripsi' => 'required',
            ],
            [
                'nama.required' => 'Nama Kategori Tidak Boleh Kosong',
                'deskripsi.required' => 'Deskripsi Tidak Boleh Kosong',
            ],
        );
        Kategori::create([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Disimpan');
        return redirect()->route('kategori');
    }

    public function edit($id)
    {
        $kategori = Kategori::find($id);
        $this->id = $kategori->id;
        $this->nama = $kategori->nama;
        $this->deskripsi = $kategori->deskripsi;
    }

    public function update()
    {
        $kategori = Kategori::find($this->id);
        $kategori->update([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
        ]);

        $this->reset();
        session()->flash('success', 'Berhasil di ubah!');
        return redirect()->route('kategori');
    }

    public function confirm($id)
    {
        $this->id = $id;
    }

    public function destroy()
    {
        $kategori = Kategori::find($this->id);
        $kategori->delete();
        $this->reset();
        session()->flash('success', 'Berhasil Hapus!');
        return redirect()->route('kategori');
    }
}
