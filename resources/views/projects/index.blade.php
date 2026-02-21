<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการโครงงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-2xl font-bold mb-5">รายการโครงงานรายวิชา</h1>
        
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4">รหัส</th>
                        <th class="p-4">ชื่อโครงงาน</th>
                        <th class="p-4">สถานะ</th>
                        <th class="p-4">ผู้รับผิดชอบ</th>
                        <th class="p-4 text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr class="border-b">
                        <td class="p-4">{{ $project->project_code }}</td>
                        <td class="p-4">{{ $project->title_th }}</td>
                        <td class="p-4">
                            @if($project->status == 'approved')
                                <span class="text-green-600">อนุมัติแล้ว</span>
                            @else
                                <span class="text-yellow-600">{{ $project->status }}</span>
                            @endif
                        </td>
                        <td class="p-4">{{ $project->user->name ?? 'N/A' }}</td>
                        <td class="p-4 text-center">
                            <a href="{{ route('projects.show', $project->id) }}" class="text-blue-500 underline">ดูรายละเอียด</a>
                        </td>
                    </tr>
                    @endforeach {{-- มักจะลืมตัวนี้ --}}
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> {{-- ตรวจสอบว่ามี tag ปิดครบ --}}