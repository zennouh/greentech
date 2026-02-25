<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Product::class, 'product');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::with('category')->when(
            $request->query("search"),
            function ($query) use ($request) {
                return $query->where('name', 'like', '%' . $request->search . '%');
            }
        )->latest()->get();
        return view("pages.product.products", compact("products"));
    }

    public function create()
    {
        $categories = Category::all();
        return view("pages.product.create", compact("categories"));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view("pages.product.product", compact("product"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view("pages.product.edit", compact("product", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }

    public function export(Request $request)
    {
        // Create an empty Product model instance just to check the policy logic if needed, 
        // OR define a separate gate. Since ProductPolicy doesn't have 'export', let's use a Gate check directly 
        // against the permission name, OR add 'export' to ProductPolicy. 
        // The implementation plan suggested creating a policy method or direct check.
        // Given existing policy structure, let's assume `products.export` permission exists.

        if (!auth()->user()->can('products.export')) {
            abort(403);
        }

        $products = Product::with('category')->when(
            $request->query("search"),
            function ($query) use ($request) {
                return $query->where('name', 'like', '%' . $request->search . '%');
            }
        )->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Price');
        $sheet->setCellValue('D1', 'Stock');
        $sheet->setCellValue('E1', 'Category');

        // Data
        $row = 2;
        foreach ($products as $product) {
            $sheet->setCellValue('A' . $row, $product->id);
            $sheet->setCellValue('B' . $row, $product->name);
            $sheet->setCellValue('C' . $row, $product->price);
            $sheet->setCellValue('D' . $row, $product->stock);
            $sheet->setCellValue('E' . $row, $product->category ? $product->category->name : 'N/A');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);

        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="products.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
