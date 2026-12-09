<?php
class ModelCategory extends MasterModel
{
    public function getCategories()
    {
        $sql = "SELECT * FROM category WHERE deleted = 0";
        return $this->connect->getList($sql);
    }

    public function getCategoryById($id)
    {
        $sql = "SELECT * FROM category WHERE cat_id = '{$id}'";
        return $this->connect->getInstance($sql);
    }

    public function insertCategory($id, $name)
    {
        $sql = "INSERT INTO category VALUES('$id', '$name')";
        return $this->connect->exec($sql);
    }

    public function deleteCategory($id)
    {
        $sql = "UPDATE category SET deleted = 1 WHERE cat_id = '$id'";
        return $this->connect->exec($sql);
    }
}
