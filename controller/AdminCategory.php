<?php
require_once "./model/ModelCategory.php";

class AdminCategory
{
    public function index()
    {
        $model = new ModelCategory();
        $result = $model->getCategories();
        require_once "./view/admin/category/index.php";
    }

    public function edit()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $cat_id = $_POST["cat-id"];
            $cat_name = $_POST["cat-name"];

            $model = new ModelCategory();
            if (isset($_GET["id"])) { // update

            } else { // insert

            }

            if (!$model->getCategoryById($cat_id)) {
                if ($model->insertCategory($cat_id, $cat_name))
                    flash("success", "Thêm danh mục thành công");
                else
                    flash("error", "Thêm danh mục không thành công");
                header("Location: ?controller=AdminCategory&action=index");
            }
        } else {
            if (isset($_GET["id"])) { // update
                $id = $_GET["id"];
                $model = new ModelCategory();
                $result = $model->getCategoryById($id);
            }

            require_once "./view/admin/category/edit.php";
        }
    }

    public function delete()
    {
        $id = $_GET["id"];
        $model = new ModelCategory();
        if ($model->deleteCategory($id))
            flash("success", "Xóa danh mục thành công");
        else
            flash("error", "Xóa danh mục không thành công");
        header("Location: ?controller=AdminCategory&action=index");
    }
}
