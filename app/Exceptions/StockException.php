<?php

namespace App\Exceptions;

use DomainException;

/** Pelanggaran aturan stok yang pesannya aman ditampilkan ke petugas. */
class StockException extends DomainException
{
}