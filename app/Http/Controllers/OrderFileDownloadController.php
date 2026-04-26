<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderFileDownloadController extends Controller
{
    public function show(Order $order, OrderFile $file): StreamedResponse|Response
    {
        $this->authorize('downloadFile', $order);

        abort_unless($file->order_id === $order->id, 404);

        if (! request()->user()->is_admin && ! $file->isDelivery()) {
            abort(403);
        }

        return Storage::disk($file->disk)->download(
            $file->path,
            $file->original_name ?: basename($file->path)
        );
    }
}
