<?php

namespace App\Core;

class Router
{
    protected array $routes = [];

    /**
     * إضافة مسار جديد لنظام التوجيه
     * 
     * @param string $method (GET, POST, PUT, DELETE, etc.)
     * @param string $path
     * @param string $handler (Controller@method)
     */
    public function add(string $method, string $path, string $handler): void
    {
        // تنظيف المسار لتوحيده
        $path = '/' . trim($path, '/');
        if ($path === '') {
            $path = '/';
        }

        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler
        ];
    }

    /**
     * اختصارات إضافة المسارات الشائعة
     */
    public function get(string $path, string $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, string $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * تنفيذ التوجيه للطلب الحالي
     */
    public function dispatch(string $uri, string $method): void
    {
        $method = strtoupper($method);

        // 1. تنظيف الـ URI من Query Parameters والـ Trailing Slashes
        $parsedUrl = parse_url($uri, PHP_URL_PATH);
        $cleanUri = '/' . trim($parsedUrl ?? '/', '/');
        if ($cleanUri === '') {
            $cleanUri = '/';
        }

        // 2. البحث عن المسار المطابق
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            // تحويل المسارات التي تحتوي على متغيرات مثل {id} إلى Regular Expression
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_-]+)', $route['path']);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $cleanUri, $matches)) {
                // استخراج المعاملات الديناميكية (مثل id)
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                list($controllerName, $action) = explode('@', $route['handler']);
                
                // التأكد من دعم الـ Namespaces المختلفة
                $fullControllerClass = str_contains($controllerName, '\\') 
                    ? $controllerName 
                    : "App\\Controllers\\" . $controllerName;

                if (class_exists($fullControllerClass)) {
                    $controller = new $fullControllerClass();

                    if (method_exists($controller, $action)) {
                        // استدعاء الدالة وتمرير المعاملات إليها
                        call_user_func_array([$controller, $action], $params);
                        return;
                    } else {
                        $this->renderError(500, "الدالة ({$action}) غير موجودة في الـ Controller ({$fullControllerClass}).");
                        return;
                    }
                } else {
                    $this->renderError(500, "الـ Controller ({$fullControllerClass}) غير موجود.");
                    return;
                }
            }
        }

        // 3. في حال عدم العثور على المسار (404)
        $this->renderError(404, "الصفحة المطلوبة غير موجودة ({$cleanUri}).");
    }

    /**
     * طباعة صفحة الخطأ بأسلوب مرتب
     */
    private function renderError(int $code, string $message): void
    {
        http_response_code($code);
        
        // إمكانية تخصيص قالب 404 إن وجد في المجلد
        $viewPath = __DIR__ . "/../../views/errors/{$code}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
            exit;
        }

        echo "<div style='font-family: Tahoma, sans-serif; text-align: center; margin-top: 80px; color: #333;'>";
        echo "<h1 style='font-size: 60px; margin-bottom: 10px; color: #e74c3c;'>{$code}</h1>";
        echo "<h2>" . ($code === 404 ? "الصفحة غير موجودة" : "خطأ في النظام") . "</h2>";
        echo "<p style='color: #666; font-size: 16px;'>" . htmlspecialchars($message) . "</p>";
        echo "<a href='/' style='display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #3498db; color: #fff; text-decoration: none; border-radius: 5px;'>العودة للرئيسية</a>";
        echo "</div>";
        exit;
    }
}