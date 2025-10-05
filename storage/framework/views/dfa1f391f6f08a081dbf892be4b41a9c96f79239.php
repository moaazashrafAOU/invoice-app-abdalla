<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
    <style>
        body {
            font-family: "Cairo", sans-serif;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }
        .register-box img {
            width: 80px;
            margin-bottom: 15px;
        }
        h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #2980b9;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        a {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <!-- حط اللوجو بتاعك هنا -->
        <img src="/logo.png" alt="شعار الشركة">

        <h1>إنشاء حساب جديد</h1>

        <?php if($errors->any()): ?>
            <div class="error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            <input type="text" name="name" placeholder="الاسم الكامل" value="<?php echo e(old('name')); ?>" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" value="<?php echo e(old('email')); ?>" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required>
            
            <button type="submit">تسجيل</button>
        </form>

        <a href="<?php echo e(route('login')); ?>">لديك حساب بالفعل؟ تسجيل الدخول</a>
    </div>
</body>
</html>
<?php /**PATH F:\ABDALLA\invoice-app-final-updated\invoice-app\resources\views/auth/register.blade.php ENDPATH**/ ?>