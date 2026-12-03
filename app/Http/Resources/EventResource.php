<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Status operasi (true/false)
     *
     * @var bool
     */
    public $status;

    /**
     * Pesan response
     *
     * @var string
     */
    public $message;

    /**
     * Data resource
     *
     * @var mixed
     */
    public $resource;

    /**
     * Konstruktor fleksibel
     *
     * @param  mixed  $status
     * @param  string|null  $message
     * @param  mixed  $resource
     * @return void
     */
    public function __construct($status = true, $message = 'Data Event', $resource = null)
    {
        if (func_num_args() === 1 && !is_bool($status)) {
            parent::__construct($status);
            $this->status = true;
            $this->message = 'Berhasil mengambil data event';
        } else {
            parent::__construct($resource);
            $this->status = (bool) $status;
            $this->message = (string) $message;
        }
    }

    /**
     * Transformasi data resource ke dalam format JSON standar.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'success' => $this->status,
            'message' => $this->message,
            'data'    => $this->resource,
        ];
    }
}
