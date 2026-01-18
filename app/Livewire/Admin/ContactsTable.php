<?php

namespace App\Livewire\Admin;

use App\Models\Contact;
use Livewire\Component;
use Livewire\WithPagination;

class ContactsTable extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = 'all'; // all, read, unread

    // For viewing message
    public $viewingMessage = null;

    // For delete confirmation
    public $confirmingDelete = null;

    protected $queryString = ['search', 'filterStatus'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function viewMessage($contactId)
    {
        $contact = Contact::find($contactId);
        if ($contact && !$contact->is_read) {
            $contact->update(['is_read' => true]);
        }
        $this->viewingMessage = $contact;
    }

    public function closeMessage()
    {
        $this->viewingMessage = null;
    }

    public function toggleRead($contactId)
    {
        $contact = Contact::find($contactId);
        $contact->update(['is_read' => !$contact->is_read]);
    }

    public function confirmDelete($contactId)
    {
        $this->confirmingDelete = $contactId;
    }

    public function cancelDelete()
    {
        $this->confirmingDelete = null;
    }

    public function delete($contactId)
    {
        Contact::find($contactId)->delete();
        $this->confirmingDelete = null;

        if ($this->viewingMessage && $this->viewingMessage->id == $contactId) {
            $this->viewingMessage = null;
        }

        session()->flash('success', 'Message deleted successfully!');
    }

    public function render()
    {
        $contacts = Contact::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('subject', 'like', '%' . $this->search . '%')
                    ->orWhere('message', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterStatus === 'read', fn($q) => $q->where('is_read', true))
            ->when($this->filterStatus === 'unread', fn($q) => $q->where('is_read', false))
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::where('is_read', false)->count(),
        ];

        return view('livewire.admin.contacts-table', [
            'contacts' => $contacts,
            'stats' => $stats,
        ]);
    }
}
