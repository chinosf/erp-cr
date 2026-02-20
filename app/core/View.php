<?php
/**
 * Visor (View) Base - ERP-CR
 */

class View {
    private $data = [];
    private $layout = 'default';

    /**
     * Asignar datos a la vista
     */
    public function assign($key, $value) {
        $this->data[$key] = $value;
    }

    /**
     * Renderizar vista
     */
    public function render($template, $layout = null) {
        $this->data['content'] = $this->getTemplateContent($template);
        
        if ($layout) {
            $this->layout = $layout;
        }
        
        $layoutPath = APP_PATH . '/app/tpl/' . $this->layout . '.php';
        
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            echo $this->data['content'];
        }
    }

    /**
     * Obtener contenido del template
     */
    private function getTemplateContent($template) {
        $templatePath = APP_PATH . '/app/modulos/' . $template . '.php';
        
        if (file_exists($templatePath)) {
            ob_start();
            extract($this->data);
            include $templatePath;
            return ob_get_clean();
        }
        
        return "Template no encontrado: " . $template;
    }

    /**
     * Renderizar parcial (partial)
     */
    public function partial($partialName, $data = []) {
        $partialPath = APP_PATH . '/app/tpl/partials/' . $partialName . '.php';
        
        if (file_exists($partialPath)) {
            extract(array_merge($this->data, $data));
            include $partialPath;
        }
    }

    /**
     * Escape de HTML
     */
    public function escape($string) {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Formatear fecha
     */
    public function formatDate($date, $format = DATE_FORMAT) {
        if (!$date) return '';
        $d = new DateTime($date);
        return $d->format($format);
    }

    /**
     * Formatear moneda
     */
    public function formatCurrency($amount) {
        return CURRENCY_SYMBOL . ' ' . number_format($amount, 2, ',', '.');
    }
}