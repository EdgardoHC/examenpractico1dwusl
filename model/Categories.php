<?php class Categories
{
    private $CategoryID;
    private $CategoryName;
    private $Description;
    public function getCategoryID()
    {
        return $this->CategoryID;
    }
    public function setCategoryID($value)
    {
        $this->CategoryID = $value;
    }
    public function getCategoryName()
    {
        return $this->CategoryName;
    }
    public function setCategoryName($value)
    {
        $this->CategoryName = $value;
    }
    public function getDescription()
    {
        return $this->Description;
    }
    public function setDescription($value)
    {
        $this->Description = $value;
    }
}
