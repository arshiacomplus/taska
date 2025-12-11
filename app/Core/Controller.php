<?php
namespace App\Core;
use eftec\bladeone\BladeOne;
use App\Lib\Language;
class Controller
{
    protected function view($view, $data = [], $returnAsString = false)
    {
        $viewsPath = BASE_PATH . 'content/themes/default/views';
        $cachePath = BASE_PATH . 'content/themes/default/cache';
        if (!is_dir($cachePath)) {
            mkdir($cachePath, 0777, true);
        }
        $blade = new BladeOne($viewsPath, $cachePath, BladeOne::MODE_AUTO);
        $blade->directive('trans', function($expression) {
            return "<?php echo App\\Lib\\Language::translate($expression); ?>";
        });
        $blade->share('__translations', \App\Lib\Language::getTranslations());
        if ($returnAsString) {
            return $blade->run($view, $data);
        }
        echo $blade->run($view, $data);
    }
}