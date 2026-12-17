<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true; // "hapus" = diarsipkan, histori transaksi tetap aman
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'category_id', 'event_name', 'slug', 'description', 'poster', 'event_date',
        'start_time', 'venue', 'price', 'quota', 'sold', 'max_per_order', 'status',
    ];

    /** Query dasar acara + nama kategori */
    public function withCategory()
    {
        return $this->select('events.*, event_categories.category_name, event_categories.icon')
            ->join('event_categories', 'event_categories.id = events.category_id');
    }

    /** Acara yang tampil ke publik */
    public function catalog()
    {
        return $this->withCategory()
            ->where('events.status', 'published')
            ->where('events.event_date >=', date('Y-m-d'));
    }

    public function uniqueSlug(string $nama, ?int $exceptId = null): string
    {
        $dasar = url_title($nama, '-', true) ?: 'acara';
        $slug  = $dasar;
        $i     = 2;

        while (true) {
            $q = $this->db->table('events')->where('slug', $slug);
            if ($exceptId) {
                $q->where('id !=', $exceptId);
            }
            if ($q->countAllResults() === 0) {
                return $slug;
            }
            $slug = $dasar . '-' . $i++;
        }
    }
}
