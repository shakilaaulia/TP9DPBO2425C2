<?php
interface KontrakViewSirkuit
{
    public function tampilListSirkuit($data): string;
    public function tampilFormSirkuit($data = null): string;
}
?>