<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'status' => 'Success',
            'message' => 'Berhasil mengambil seluruh data mahasiswa.',
            'data' => $students
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'nim' => 'required|string|max:20|unique:students,nim',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:students,email',
                'address' => 'required|string',
                'phone' => 'required|string|max:20',
            ],
            $this->messages(),
            $this->attributes()
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Gagal menambahkan data mahasiswa. Periksa kembali input Anda.',
                'errors' => $validator->errors(),
                'data' => null
            ], 422);
        }

        $student = Student::create([
            'nim' => $request->nim,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'data' => $student
        ], 201);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Data mahasiswa tidak ditemukan.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil ditemukan.',
            'data' => $student
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Data mahasiswa tidak ditemukan, tidak dapat melakukan update.',
                'data' => null
            ], 404);
        }

        $validator = Validator::make(
            $request->all(),
            [
                'nim' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('students', 'nim')->ignore($student->id),
                ],
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('students', 'email')->ignore($student->id),
                ],
                'address' => 'required|string',
                'phone' => 'required|string|max:20',
            ],
            $this->messages(),
            $this->attributes()
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Gagal memperbarui data mahasiswa. Periksa kembali input Anda.',
                'errors' => $validator->errors(),
                'data' => null
            ], 422);
        }

        $student->update([
            'nim' => $request->nim,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil diperbarui.',
            'data' => $student
        ], 200);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Data mahasiswa tidak ditemukan, tidak dapat dihapus.',
                'data' => null
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil dihapus.',
            'data' => $student
        ], 200);
    }

    private function messages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute tidak boleh lebih dari :max karakter.',
            'email' => ':attribute harus berupa email yang valid.',
            'unique' => ':attribute sudah digunakan, silakan gunakan yang lain.',
        ];
    }

    private function attributes()
    {
        return [
            'nim' => 'NIM',
            'name' => 'nama',
            'email' => 'email',
            'address' => 'alamat',
            'phone' => 'nomor telepon',
        ];
    }
}