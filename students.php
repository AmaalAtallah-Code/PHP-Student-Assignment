<?php
// 1. بيانات الطلاب (المصفوفة)
$students = [
    ["name" => "محمد علي", "age" => 20, "grade" => 95],
    ["name" => "سارة حسن", "age" => 22, "grade" => 88],
    ["name" => "أحمد محمود", "age" => 21, "grade" => 75],
    ["name" => "ليان خالد", "age" => 19, "grade" => 62],
    ["name" => "ياسين عمر", "age" => 23, "grade" => 45],
];

// 2. دالة حساب الحالة
function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    if ($grade >= 80) return "جيد جداً";
    if ($grade >= 70) return "جيد";
    if ($grade >= 60) return "مقبول";
    return "راسب";
}

// 3. حساب الإحصائيات
$grades = array_column($students, 'grade');
$maxGrade = max($grades);
$minGrade = min($grades);
$averageGrade = array_sum($grades) / count($students);
$passedCount = 0;
foreach ($grades as $g) { if ($g >= 60) $passedCount++; }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تكليف إدارة الطلاب</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #f4f4f4; }
        .stats { background-color: #e9f7ef; padding: 15px; width: fit-content; border: 1px solid #27ae60; }
    </style>
</head>
<body>

    <h2>بيانات الطلاب</h2>
    <table>
        <tr>
            <th>اسم الطالب</th>
            <th>العمر</th>
            <th>الدرجة</th>
            <th>الحالة</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo $s['name']; ?></td>
            <td><?php echo $s['age']; ?></td>
            <td><?php echo $s['grade']; ?></td>
            <td><?php echo calculateStatus($s['grade']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="stats">
        <h3>إحصائيات عامة:</h3>
        <p>أعلى درجة: <b><?php echo $maxGrade; ?></b></p>
        <p>أقل درجة: <b><?php echo $minGrade; ?></b></p>
        <p>معدل الدرجات: <b><?php echo number_format($averageGrade, 2); ?></b></p>
        <p>عدد الطلاب الناجحين: <b><?php echo $passedCount; ?></b></p>
    </div>

</body>
</html>