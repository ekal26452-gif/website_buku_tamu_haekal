<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuestFilterRequest;
use App\Http\Requests\StoreGuestRequest;
use App\Http\Requests\UpdateGuestRequest;
use App\Models\Guest;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    /**
     * Show the paginated, filterable guest list.
     */
    public function index(GuestFilterRequest $request): View
    {
        return view('guests.index', [
            'guests' => $this->filteredGuests($request)->paginate(15)->withQueryString(),
            'filters' => $this->filters($request),
        ]);
    }

    /**
     * Show the admin form for adding a guest.
     */
    public function create(): View
    {
        return view('guests.create');
    }

    /**
     * Store a guest created by an administrator.
     */
    public function store(StoreGuestRequest $request): RedirectResponse
    {
        Guest::create($this->guestAttributes($request) + [
            'check_in_at' => now(),
            'status' => Guest::STATUS_CHECKED_IN,
        ]);

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil ditambahkan.');
    }

    /**
     * Show one guest.
     */
    public function show(Guest $guest): View
    {
        return view('guests.show', compact('guest'));
    }

    /**
     * Show the guest edit form.
     */
    public function edit(Guest $guest): View
    {
        return view('guests.edit', compact('guest'));
    }

    /**
     * Update the guest's personal details.
     */
    public function update(UpdateGuestRequest $request, Guest $guest): RedirectResponse
    {
        $guest->update($this->guestAttributes($request));

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    /**
     * Delete a guest and its visit history.
     */
    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil dihapus.');
    }

    /**
     * Check in a guest from the public form.
     */
    public function checkIn(StoreGuestRequest $request): RedirectResponse
    {
        Guest::create($this->guestAttributes($request) + [
            'check_in_at' => now(),
            'status' => Guest::STATUS_CHECKED_IN,
        ]);

        return redirect()->route('check-in.create')->with('success', 'Check-in berhasil. Selamat berkunjung!');
    }

    /**
     * Show guests who are currently visiting.
     */
    public function checkOutIndex(Request $request): View
    {
        return view('check-out.index', [
            'guests' => Guest::checkedIn()
                ->search($request->string('search')->toString())
                ->latest('check_in_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    /**
     * Check out a guest in one action.
     */
    public function checkOut(Guest $guest): RedirectResponse
    {
        if ($guest->status !== Guest::STATUS_CHECKED_IN) {
            return back()->with('error', 'Tamu ini sudah melakukan check-out.');
        }

        $guest->update([
            'check_out_at' => now(),
            'status' => Guest::STATUS_CHECKED_OUT,
        ]);

        return back()->with('success', 'Check-out berhasil. Terima kasih.');
    }

    /**
     * Stream the filtered guest report as CSV.
     */
    public function export(GuestFilterRequest $request): StreamedResponse
    {
        $guests = $this->filteredGuests($request)->cursor();

        return response()->streamDownload(function () use ($guests): void {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'ID', 'Nama', 'Instansi', 'Telepon', 'Keperluan', 'Ditemui Oleh',
                'Check In', 'Check Out', 'Status',
            ]);

            foreach ($guests as $guest) {
                fputcsv($handle, [
                    $guest->id,
                    self::csvValue($guest->name),
                    self::csvValue($guest->organization),
                    self::csvValue($guest->phone),
                    self::csvValue($guest->purpose),
                    self::csvValue($guest->host_name),
                    $guest->check_in_at?->format('Y-m-d H:i:s'),
                    $guest->check_out_at?->format('Y-m-d H:i:s'),
                    $guest->status,
                ]);
            }

            fclose($handle);
        }, 'laporan-buku-tamu-'.now()->format('Y-m-d-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Show a printable, filtered guest report.
     */
    public function report(GuestFilterRequest $request): View
    {
        return view('guests.report', [
            'guests' => $this->filteredGuests($request)->get(),
            'filters' => $this->filters($request),
        ]);
    }

    /**
     * Apply the shared search, status and date filters.
     */
    private function filteredGuests(GuestFilterRequest $request): Builder
    {
        return Guest::query()
            ->search($request->string('search')->toString())
            ->withStatus($request->string('status')->toString())
            ->visitedBetween(
                $request->string('date_from')->toString(),
                $request->string('date_to')->toString(),
            )
            ->orderByDesc('check_in_at')
            ->orderByDesc('id');
    }

    /**
     * Normalize filter values for the form and the report heading.
     *
     * @return array{search: string, status: string, date_from: string, date_to: string}
     */
    private function filters(GuestFilterRequest $request): array
    {
        return [
            'search' => $request->string('search')->trim()->toString(),
            'status' => $request->string('status')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
        ];
    }

    /**
     * Select only the guest fields editable from a form.
     *
     * @return array<string, string|null>
     */
    private function guestAttributes(StoreGuestRequest|UpdateGuestRequest $request): array
    {
        return [
            'name' => $request->string('name')->trim()->toString(),
            'organization' => $request->string('organization')->trim()->toString() ?: null,
            'phone' => $request->string('phone')->trim()->toString() ?: null,
            'purpose' => $request->string('purpose')->trim()->toString(),
            'host_name' => $request->string('host_name')->trim()->toString() ?: null,
        ];
    }

    /**
     * Neutralize spreadsheet formulas in exported text values.
     */
    private static function csvValue(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return in_array($value[0] ?? '', ['=', '+', '-', '@'], true) ? "'".$value : $value;
    }
}
