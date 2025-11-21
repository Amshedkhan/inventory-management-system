<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequisitionRequest;
use App\Models\{Requisition, Category, Type, Status, Unit, Condition};
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class RequisitionController extends Controller
{
    public function index()
    {
        // Return the blade view that contains your table (update path if different)
        return view('pages.requisitions.index', [
        'categories' => Category::all(),
        'types'      => Type::all(),
        'statuses'   => Status::all(),
    ]);
    }

    /**
     * Server-side datatable endpoint used by Yajra.
     */
    public function data(Request $request)
    {
        $query = Requisition::with(['product.category', 'product.type']);

        if ($request->search != '') {
            $query->where('request_code', 'like', "%{$request->search}%")
                ->orWhereHas('product', function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%");
                });
        }


        if ($request->status != '' && $request->status != 'all') {
            $query->whereHas('status', function ($q) use ($request) {
                $q->where('name', $request->status);
            });
        }

        if ($request->category != '' && $request->category != 'all') {
            $query->whereHas('product.category', function ($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        if ($request->type != '' && $request->type != 'all') {
            $query->whereHas('product.type', function ($q) use ($request) {
                $q->where('id', $request->type);
            });
        }

        return DataTables::of($query)
            ->addColumn('product_name', fn($r) => $r->product?->name)
            ->addColumn('category', fn($r) => $r->product?->category?->name)
            ->addColumn('type', fn($r) => $r->product?->type?->name)
            ->addColumn('status', function ($r) {
                return '<div class="'.$r->status->class.'">'.$r->status->name.'</div>';
            })
            ->addColumn('actions', function ($r) {
                return view('pages.requisitions.partials.actions', compact('r'))->render();
            })
            ->rawColumns(['status','actions'])
            ->make(true);
    }

    // Below are typical RESTful methods (skeletons). Implement validation and logic as needed.

    public function create()
    {
        // return view with products, categories etc.
        return view('pages.requisitions.create', [
        'categories' => Category::all(),
        'units'      => Unit::all(),
        'conditions'   => Condition::all(),
    ]);
    }

    public function store(RequisitionRequest $request)
    {
        dd($request->all());
        // validate and create
        // $data = $request->validate([
        //     'request_code' => 'required|unique:requisitions,request_code',
        //     'date' => 'required|date',
        //     'product_id' => 'required|exists:products,id',
        //     'quantity' => 'required|integer|min:1',
        //     // other validations...
        // ]);

        // Requisition::create($data);

        // return redirect()->route('requisitions.index')->with('success', 'Requisition created.');
    }

    public function show($id)
    {
        $requisition = Requisition::with(['product.category', 'product.type', 'approvals'])->findOrFail($id);
        return view('requisitions.show', compact('requisition'));
    }

    

    public function edit($id)
    {
        $requisition = Requisition::findOrFail($id);
        return view('requisitions.edit', compact('requisition'));
    }

    public function update(Request $request, $id)
    {
        $requisition = Requisition::findOrFail($id);
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            // other rules
        ]);
        $requisition->update($data);
        return redirect()->route('requisitions.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Requisition::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
