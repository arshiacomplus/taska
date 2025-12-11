<?php
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Lib\Language;
class LanguageController extends Controller
{
    public function index()
    {
        $currentLang = $_SESSION['language'] ?? 'fa_IR';
        $baseTranslations = Language::getBaseTranslations($currentLang);
        $customTranslations = Language::getCustomTranslations($currentLang);
        $searchColumn = $_GET['search_column'] ?? 'value';
        $searchQuery = $_GET['search_query'] ?? null;
        if ($searchQuery) {
            $filteredTranslations = [];
            foreach ($baseTranslations as $key => $value) {
                $searchTarget = ($searchColumn === 'key') ? $key : $value;
                if (stripos($searchTarget, $searchQuery) !== false) {
                    $filteredTranslations[$key] = $value;
                }
            }
            $baseTranslations = $filteredTranslations;
        }
        $perPage = $_SESSION['lang_per_page'] ?? 15;
        if (isset($_GET['perPage'])) {
            $perPage = (int)$_GET['perPage'];
            $_SESSION['lang_per_page'] = $perPage;
        }
        $currentPage = $_GET['page'] ?? 1;
        $totalRecords = count($baseTranslations);
        $totalPages = ceil($totalRecords / $perPage);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedTranslations = array_slice($baseTranslations, $offset, $perPage, true);
        $pagination = (object) [
            'data' => $paginatedTranslations,
            'currentPage' => (int) $currentPage,
            'totalPages' => (int) $totalPages,
            'perPage' => (int) $perPage,
            'totalRecords' => (int) $totalRecords
        ];
        $data = [
            'pagination' => $pagination,
            'customTranslations' => $customTranslations,
            'currentLang' => $currentLang,
            'perPageOptions' => [10, 15, 25, 50, 100],
            'search' => [
                'column' => $searchColumn,
                'query' => $searchQuery
            ]
        ];
        $this->view('admin.language.index', $data);
    }
    public function update()
    {
        $currentLang = $_POST['language'] ?? 'fa_IR';
        $translations = $_POST['translations'] ?? [];
        if (Language::saveCustomTranslations($currentLang, $translations)) {
            $_SESSION['flash_message'] = trans('translations_saved_successfully');
        } else {
            $_SESSION['flash_error'] = trans('error_saving_translations');
        }
        header('Location: /admin/language');
        exit();
    }
    /**
     * Exports custom translations for the current language to a JSON file.
     */
    public function export()
    {
        $currentLang = $_SESSION['language'] ?? 'fa_IR';
        $customTranslations = Language::getCustomTranslations($currentLang);
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="custom_translations_'.$currentLang.'.json"');
        echo json_encode($customTranslations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit();
    }
    /**
     * Imports custom translations from a JSON file.
     */
    public function import()
    {
        $currentLang = $_SESSION['language'] ?? 'fa_IR';
        if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = trans('import_error_no_file');
            header('Location: /admin/language');
            exit();
        }
        $file = $_FILES['import_file'];
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        if (strtolower($fileExtension) !== 'json') {
            $_SESSION['flash_error'] = trans('import_error_invalid_file');
            header('Location: /admin/language');
            exit();
        }
        $allowed_mime_types = ['application/json', 'text/plain'];
        $file_mime_type = mime_content_type($file['tmp_name']);
        if (!in_array($file_mime_type, $allowed_mime_types)) {
            $_SESSION['flash_error'] = trans('import_error_invalid_file');
            header('Location: /admin/language');
            exit();
        }
        $content = file_get_contents($file['tmp_name']);
        $translations = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            Language::saveCustomTranslations($currentLang, $translations);
            $_SESSION['flash_message'] = trans('import_success');
        } else {
            $_SESSION['flash_error'] = trans('import_error_invalid_file');
        }
        header('Location: /admin/language');
        exit();
    }
}