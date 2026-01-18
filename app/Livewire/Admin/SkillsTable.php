<?php

namespace App\Livewire\Admin;

use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

class SkillsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';

    // For inline editing/creating
    public $showModal = false;
    public $editingSkill = null;
    public $name = '';
    public $percentage = 50;
    public $category = '';
    public $icon = '';

    // For delete confirmation
    public $confirmingDelete = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'percentage' => 'required|integer|min:0|max:100',
        'category' => 'nullable|string|max:255',
        'icon' => 'nullable|string|max:255',
    ];

    protected $queryString = ['search', 'sortField', 'sortDirection'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openModal($skillId = null)
    {
        $this->resetValidation();

        if ($skillId) {
            $skill = Skill::find($skillId);
            $this->editingSkill = $skillId;
            $this->name = $skill->name;
            $this->percentage = $skill->percentage;
            $this->category = $skill->category ?? '';
            $this->icon = $skill->icon ?? '';
        } else {
            $this->editingSkill = null;
            $this->name = '';
            $this->percentage = 50;
            $this->category = '';
            $this->icon = '';
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'percentage' => $this->percentage,
            'category' => $this->category ?: null,
            'icon' => $this->icon ?: null,
        ];

        if ($this->editingSkill) {
            Skill::find($this->editingSkill)->update($data);
            session()->flash('success', 'Skill updated successfully!');
        } else {
            Skill::create($data);
            session()->flash('success', 'Skill created successfully!');
        }

        $this->closeModal();
    }

    public function confirmDelete($skillId)
    {
        $this->confirmingDelete = $skillId;
    }

    public function cancelDelete()
    {
        $this->confirmingDelete = null;
    }

    public function delete($skillId)
    {
        Skill::find($skillId)->delete();
        $this->confirmingDelete = null;
        session()->flash('success', 'Skill deleted successfully!');
    }

    public function render()
    {
        $skills = Skill::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('category', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.skills-table', [
            'skills' => $skills,
        ]);
    }
}
