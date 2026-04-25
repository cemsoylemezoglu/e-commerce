<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::all();
        return view('backend.pages.contact.index', compact('contacts'));
    }



    public function destroy(Request $request)
    {
        $id = $request->id;
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return response()->json(['error' => false, 'message' => 'Başarıyla silindi.']);
    }
}
