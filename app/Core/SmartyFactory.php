<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Smarty\Smarty;

/** สร้างและกำหนดค่า Template Engine แยกจาก Controller และ Model */
final class SmartyFactory
{
    public static function create(): Smarty
    {
        $root = dirname(__DIR__, 2);
        $compileDir = $root . '/var/smarty/compile';
        $cacheDir = $root . '/var/smarty/cache';

        // Smarty compile template เป็น PHP จึงต้องเก็บนอก document root (public/)
        foreach ([$compileDir, $cacheDir] as $directory) {
            // รองรับการสร้างพร้อมกันหลาย request; ตรวจผลและสิทธิ์อีกครั้ง
            if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
                throw new RuntimeException('Cannot create Smarty runtime directory.');
            }
            if (!is_writable($directory)) {
                throw new RuntimeException('Smarty runtime directory is not writable.');
            }
        }

        // Smarty\Smarty คือ class ของ Composer package ไม่ใช่ PHP built-in
        $smarty = new Smarty();
        $smarty->setTemplateDir($root . '/app/Views/templates');
        $smarty->setCompileDir($compileDir);
        $smarty->setCacheDir($cacheDir);

        // ไม่ cache HTML response โดยค่าเริ่มต้น (ข้อมูลรายบุคคล)
        $smarty->setCaching(Smarty::CACHING_OFF);

        // ป้องกัน XSS ในบริบท HTML text/quoted attributes; ไม่ใช้ nofilter กับข้อมูลผู้ใช้
        $smarty->setEscapeHtml(true);

        return $smarty;
    }
}
