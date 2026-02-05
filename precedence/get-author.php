<?php
require_once("classes/cls-category.php");
$obj_category = new Category();

$catId = (int)$_POST['catId'];


    $condition = "`catId` = '" . $catId . "'";
    $category_details = $obj_category->getCategoryDetails('catId,author_id', $condition, '', '', 0);
    $category_detail_user = end($category_details);
    
if ($category_detail_user) {
    $author_id = $category_detail_user['author_id'];
}

echo $author_id; // return just the author_id
