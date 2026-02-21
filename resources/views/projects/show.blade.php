<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดโครงงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg rounded-xl">
        <div class="flex justify-between items-start border-b pb-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-blue-800">{{ $project->title_th }}</h1>
                <p class="text-gray-500 italic">{{ $project->title_en }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-bold bg-blue-100 text-blue-700">
                {{ strtoupper($project->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-8 text-sm">
            <p><strong>รหัสโครงงาน:</strong> {{ $project->project_code }}</p>
            <p><strong>ผู้รับผิดชอบ:</strong> {{ $project->user->name }}</p>
        </div>

        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-2 border-l-4 border-blue-500 pl-2">บทคัดย่อ</h2>
            <p class="text-gray-700 leading-relaxed">{{ $project->abstract }}</p>
        </div>

        <h2 class="text-xl font-semibold mb-4 border-l-4 border-green-500 pl-2">รายการอุปกรณ์ (Inventory)</h2>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50">
                    <th class="p-3 border-b">ชื่ออุปกรณ์</th>
                    <th class="p-3 border-b text-center">จำนวน</th>
                    <th class="p-3 border-b text-right">ราคา/หน่วย</th>
                    <th class="p-3 border-b text-right">รวม</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->equipments as $item)
                <tr>
                    <td class="p-3 border-b">{{ $item->name }}</td>
                    <td class="p-3 border-b text-center">{{ $item->amount }}</td>
                    <td class="p-3 border-b text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="p-3 border-b text-right font-semibold">
                        {{ number_format($item->amount * $item->unit_price, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-yellow-50">
                    <td colspan="3" class="p-3 text-right font-bold">งบประมาณรวมทั้งสิ้น:</td>
                    <td class="p-3 text-right font-bold text-xl text-red-600">
                        {{ number_format($totalBudget, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-10 text-center">
            <a href="{{ route('projects.index') }}" class="text-gray-500 hover:underline">← กลับหน้าหลัก</a>
        </div>
    </div>
</body>
</html>