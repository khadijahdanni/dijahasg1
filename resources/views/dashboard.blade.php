<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- 🌟 Enhanced Modern CSS -->
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: url('border.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 3rem;
            color: #1f2937;
        }

        .max-w-4xl {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
        }

        h2 {
            color: #1f2937;
        }

        .text-3xl {
            font-size: 2.25rem;
        }

        .text-2xl {
            font-size: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            background-color: #f9fafb;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            background-color: #fff;
        }

        button,
        a.bg-gray-500 {
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        button:hover,
        a.bg-gray-500:hover {
            transform: scale(1.03);
            opacity: 0.95;
        }

        .bg-blue-600 {
            background-color: #2563eb;
            color: #fff;
        }

        .bg-blue-600:hover {
            background-color: #1d4ed8;
        }

        .bg-gray-500 {
            background-color: #6b7280;
            color: #fff;
        }

        .bg-gray-500:hover {
            background-color: #4b5563;
        }

        .success-alert {
            background-color: #dcfce7;
            border: 1px solid #22c55e;
            color: #15803d;
            padding: 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            box-shadow: 0 4px 8px rgba(34, 197, 94, 0.1);
        }

        .table-wrapper {
            overflow: hidden;
            border-radius: 0.5rem;
            margin-top: 1rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background-color: #f9fafb;
            color: #374151;
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid #e5e7eb;
        }

        tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: #f0f9ff;
            transition: background-color 0.2s;
        }

        .action-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border-radius: 0.375rem;
            text-decoration: none;
            color: white;
            transition: background-color 0.2s, transform 0.2s;
        }

        .edit-btn {
            background-color: #facc15;
            color: #1f2937;
        }

        .edit-btn:hover {
            background-color: #eab308;
            transform: scale(1.05);
        }

        .delete-btn {
            background-color: #ef4444;
        }

        .delete-btn:hover {
            background-color: #dc2626;
            transform: scale(1.05);
        }

        .italic {
            font-style: italic;
            color: #6b7280;
        }

        .flex {
            display: flex;
        }

        .space-x-2 > * + * {
            margin-left: 0.5rem;
        }

        .mb-4 {
            margin-bottom: 1.25rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }

        .mb-8 {
            margin-bottom: 2rem;
        }

        .border-b {
            border-bottom: 2px solid #e5e7eb;
        }

        .pb-2 {
            padding-bottom: 0.5rem;
        }

        .text-gray-800 {
            color: #1f2937;
        }

        .shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .rounded {
            border-radius: 0.5rem;
        }

        .transition {
            transition: all 0.3s ease-in-out;
        }

        .text-center {
            text-align: center;
        }

        .py-6 {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        /* ✅ Fix: make form area transparent but keep Student List white */
        .max-w-4xl {
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
        }

        h2.text-2xl,
        h2.text-2xl + .table-wrapper {
            background-color: white !important;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md">

    <h2 class="text-3xl font-extrabold mb-6 text-gray-800">
        {{ isset($isEdit) && $isEdit ? 'Edit Student' : 'Student Detail' }}
    </h2>

    {{-- Success Message --}}
    @if (session('message'))
        <div class="success-alert mb-6" role="alert">
            {{ session('message') }}
        </div>
    @endif

    {{-- Form --}}
    @if (isset($isEdit) && $isEdit)
        <form action="{{ route('students.update', $student->id) }}" method="POST" class="mb-8 bg-gray-50 p-6 rounded shadow-sm border border-gray-200">
            @method('PUT')
    @else
        <form action="{{ route('students.store') }}" method="POST" class="mb-8 bg-gray-50 p-6 rounded shadow-sm border border-gray-200">
    @endif
        @csrf

        <div class="mb-4">
            <label for="name" class="block mb-1">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name ?? '') }}" placeholder="Name" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" placeholder="Email" required>
        </div>

        <div class="mb-6">
            <label for="age" class="block mb-1">Age</label>
            <input id="age" type="number" name="age" value="{{ old('age', $student->age ?? '') }}" placeholder="Age" required>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded shadow transition duration-200">
            {{ isset($isEdit) && $isEdit ? 'Update' : 'Add' }} Student
        </button>

        @if (isset($isEdit) && $isEdit)
            <a href="{{ route('dashboard') }}" class="ml-4 inline-block bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-3 rounded shadow transition duration-200">
                Cancel
            </a>
        @endif
    </form>

    {{-- Student List --}}
    <h2 class="text-2xl font-extrabold mb-4 text-gray-800 border-b pb-2">Student List</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td class="flex space-x-2">
                            <a href="{{ route('students.edit', $student->id) }}" class="action-btn edit-btn">Edit</a>

                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 italic">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
