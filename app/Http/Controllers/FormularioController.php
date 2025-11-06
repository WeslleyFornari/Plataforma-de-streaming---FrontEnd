<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FormularioController extends Controller
{
    public function feedback_store(Request $request)
    {
        $data = $request->except('_token');
        Feedback::create($data);
        return response()->json(['message' => 'Obrigado por sua opinião!']);
    }

    public function contact_store(Request $request)
    {
        $data = $request->except('_token'); 
        Contact::create($data);
        return response()->json(['message' => 'Obrigado! Em breve entraremos em contato']);
    }
    
}
