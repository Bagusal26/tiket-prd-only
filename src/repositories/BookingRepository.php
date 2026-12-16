<?php

declare(strict_types=1);

final class BookingRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getFlightsByOffset(int $offset, string $sort): array
    {
        $orderSql = $sort === 'earliest'
            ? 'f.departure_time ASC, f.base_price ASC'
            : 'f.base_price ASC, f.departure_time ASC';

        $sql = "
            SELECT
                f.*,
                orig.code AS origin_code,
                orig.city AS origin_city,
                dest.code AS destination_code,
                dest.city AS destination_city
            FROM flights f
            INNER JOIN airports orig ON orig.id = f.origin_airport_id
            INNER JOIN airports dest ON dest.id = f.destination_airport_id
            WHERE orig.code = 'SUB'
              AND dest.code = 'DPS'
              AND f.flight_date_offset = :offset
            ORDER BY {$orderSql}
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':offset' => $offset]);
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getFlightById(int $flightId): ?array
    {
        $sql = '
            SELECT
                f.*,
                orig.code AS origin_code,
                orig.city AS origin_city,
                dest.code AS destination_code,
                dest.city AS destination_city
            FROM flights f
            INNER JOIN airports orig ON orig.id = f.origin_airport_id
            INNER JOIN airports dest ON dest.id = f.destination_airport_id
            WHERE f.id = :id
            LIMIT 1
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $flightId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getActiveAddons(): array
    {
        $stmt = $this->pdo->query('
            SELECT *
            FROM addons
            WHERE is_active = 1
            ORDER BY FIELD(code, "delay_insurance", "airport_car"), id ASC
        ');
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getAddonById(int $addonId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM addons WHERE id = :id AND is_active = 1 LIMIT 1');
        $stmt->execute([':id' => $addonId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function createOrUpdateDraftBooking(
        string $sessionToken,
        int $flightId,
        string $flightDateIso,
        ?int $existingBookingId = null
    ): int {
        $flight = $this->getFlightById($flightId);
        if ($flight === null) {
            throw new RuntimeException('Jadwal penerbangan tidak ditemukan.');
        }

        $ticketPrice = (int) $flight['base_price'];
        $serviceFee = (int) $flight['service_fee'];

        if ($existingBookingId !== null) {
            $existing = $this->getBookingHeader($existingBookingId, $sessionToken);
            if ($existing !== null && in_array($existing['status'], ['draft', 'pending_payment', 'failed'], true)) {
                $addonsTotal = (int) $existing['addons_total'];
                $totalAmount = $ticketPrice + $serviceFee + $addonsTotal;

                $stmt = $this->pdo->prepare('
                    UPDATE bookings
                    SET flight_id = :flight_id,
                        flight_date = :flight_date,
                        ticket_price = :ticket_price,
                        service_fee = :service_fee,
                        total_amount = :total_amount
                    WHERE id = :id AND session_token = :session_token
                ');
                $stmt->execute([
                    ':flight_id' => $flightId,
                    ':flight_date' => $flightDateIso,
                    ':ticket_price' => $ticketPrice,
                    ':service_fee' => $serviceFee,
                    ':total_amount' => $totalAmount,
                    ':id' => $existingBookingId,
                    ':session_token' => $sessionToken,
                ]);
                return $existingBookingId;
            }
        }

        $bookingCode = $this->generateBookingCode();
        $totalAmount = $ticketPrice + $serviceFee;

        $stmt = $this->pdo->prepare('
            INSERT INTO bookings (
                booking_code, session_token, flight_id, flight_date, status,
                ticket_price, service_fee, addons_total, total_amount, last_change_note
            ) VALUES (
                :booking_code, :session_token, :flight_id, :flight_date, "draft",
                :ticket_price, :service_fee, 0, :total_amount, :last_change_note
            )
        ');
        $stmt->execute([
            ':booking_code' => $bookingCode,
            ':session_token' => $sessionToken,
            ':flight_id' => $flightId,
            ':flight_date' => $flightDateIso,
            ':ticket_price' => $ticketPrice,
            ':service_fee' => $serviceFee,
            ':total_amount' => $totalAmount,
            ':last_change_note' => 'Belum ada layanan tambahan yang dipilih',
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function generateBookingCode(): string
    {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS cnt FROM bookings');
        $count = (int) ($stmt->fetch()['cnt'] ?? 0);
        if ($count === 0) {
            return 'TRV-DEMO-001';
        }
        $candidate = sprintf('TRV-DEMO-%03d', $count + 1);
        $check = $this->pdo->prepare('SELECT id FROM bookings WHERE booking_code = :code LIMIT 1');
        $check->execute([':code' => $candidate]);
        if ($check->fetch() === false) {
            return $candidate;
        }
        return 'TRV-DEMO-' . strtoupper(bin2hex(random_bytes(3)));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getBookingHeader(int $bookingId, string $sessionToken): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT * FROM bookings WHERE id = :id AND session_token = :session_token LIMIT 1
        ');
        $stmt->execute([
            ':id' => $bookingId,
            ':session_token' => $sessionToken,
        ]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function savePassenger(int $bookingId, string $fullName, string $phone): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO passengers (booking_id, full_name, phone, passenger_type)
            VALUES (:booking_id, :full_name, :phone, "Dewasa")
            ON DUPLICATE KEY UPDATE
                full_name = VALUES(full_name),
                phone = VALUES(phone)
        ');
        $stmt->execute([
            ':booking_id' => $bookingId,
            ':full_name' => $fullName,
            ':phone' => $phone,
        ]);
    }

    /**
     * @param array<int, string> $decisions map of addon_id => 'yes'|'no'
     */
    public function saveAddonDecisions(int $bookingId, string $sessionToken, array $decisions): void
    {
        $booking = $this->getBookingHeader($bookingId, $sessionToken);
        if ($booking === null) {
            throw new RuntimeException('Data pemesanan tidak ditemukan.');
        }

        $previousMap = $this->getBookingAddonDecisions($bookingId);
        $addons = $this->getActiveAddons();

        $this->pdo->beginTransaction();
        try {
            $addonsTotal = 0;
            $changeParts = [];

            $upsert = $this->pdo->prepare('
                INSERT INTO booking_addons (booking_id, addon_id, decision, unit_price)
                VALUES (:booking_id, :addon_id, :decision, :unit_price)
                ON DUPLICATE KEY UPDATE
                    decision = VALUES(decision),
                    unit_price = VALUES(unit_price)
            ');

            foreach ($addons as $addon) {
                $addonId = (int) $addon['id'];
                if (!isset($decisions[$addonId])) {
                    continue;
                }
                $decision = $decisions[$addonId];
                $price = (int) $addon['price'];

                $upsert->execute([
                    ':booking_id' => $bookingId,
                    ':addon_id' => $addonId,
                    ':decision' => $decision,
                    ':unit_price' => $price,
                ]);

                if ($decision === 'yes') {
                    $addonsTotal += $price;
                }

                $prev = $previousMap[$addonId] ?? null;
                if ($prev !== $decision) {
                    if ($decision === 'yes') {
                        $changeParts[] = sprintf('%s ditambahkan (+%s)', $addon['name'], format_rp($price));
                    } elseif ($prev === 'yes') {
                        $changeParts[] = sprintf('%s dibatalkan (-%s)', $addon['name'], format_rp($price));
                    } else {
                        $changeParts[] = sprintf('%s: Tidak, terima kasih', $addon['name']);
                    }
                }
            }

            $lastNote = count($changeParts) > 0
                ? implode('; ', $changeParts)
                : (string) $booking['last_change_note'];

            $totalAmount = (int) $booking['ticket_price'] + (int) $booking['service_fee'] + $addonsTotal;

            $upd = $this->pdo->prepare('
                UPDATE bookings
                SET addons_total = :addons_total,
                    total_amount = :total_amount,
                    last_change_note = :last_change_note
                WHERE id = :id AND session_token = :session_token
            ');
            $upd->execute([
                ':addons_total' => $addonsTotal,
                ':total_amount' => $totalAmount,
                ':last_change_note' => $lastNote,
                ':id' => $bookingId,
                ':session_token' => $sessionToken,
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * @return array<int, string>
     */
    public function getBookingAddonDecisions(int $bookingId): array
    {
        $stmt = $this->pdo->prepare('
            SELECT addon_id, decision FROM booking_addons WHERE booking_id = :booking_id
        ');
        $stmt->execute([':booking_id' => $bookingId]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int) $row['addon_id']] = (string) $row['decision'];
        }
        return $map;
    }

    public function ensurePaymentWindow(int $bookingId, string $sessionToken): void
    {
        $booking = $this->getBookingHeader($bookingId, $sessionToken);
        if ($booking === null) {
            return;
        }

        if ($booking['status'] === 'paid') {
            return;
        }

        if (empty($booking['payment_expires_at']) || $booking['status'] === 'expired') {
            $expiresAt = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))
                ->modify('+1499 seconds')
                ->format('Y-m-d H:i:s');

            $stmt = $this->pdo->prepare('
                UPDATE bookings
                SET status = "pending_payment",
                    payment_expires_at = :expires_at
                WHERE id = :id AND session_token = :session_token
            ');
            $stmt->execute([
                ':expires_at' => $expiresAt,
                ':id' => $bookingId,
                ':session_token' => $sessionToken,
            ]);
        }
    }

    /**
     * @return array{ok:bool,status:string,message:string}
     */
    public function processPaymentAttempt(
        int $bookingId,
        string $sessionToken,
        string $method,
        bool $simulateFailure
    ): array {
        $booking = $this->getBookingHeader($bookingId, $sessionToken);
        if ($booking === null) {
            return ['ok' => false, 'status' => 'not_found', 'message' => 'Data pemesanan tidak ditemukan.'];
        }

        if (!empty($booking['payment_expires_at'])) {
            $expires = new DateTimeImmutable((string) $booking['payment_expires_at'], new DateTimeZone('Asia/Jakarta'));
            $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
            if ($now > $expires) {
                $stmtExp = $this->pdo->prepare('UPDATE bookings SET status = "expired" WHERE id = :id');
                $stmtExp->execute([':id' => $bookingId]);
                return ['ok' => false, 'status' => 'expired', 'message' => 'Batas waktu pembayaran telah habis. Silakan mulai pencarian ulang.'];
            }
        }

        $amount = (int) $booking['total_amount'];

        $this->pdo->beginTransaction();
        try {
            $payStatus = $simulateFailure ? 'failed' : 'paid';
            $paidAt = $simulateFailure ? null : date('Y-m-d H:i:s');

            $stmtPay = $this->pdo->prepare('
                INSERT INTO payments (booking_id, method, amount, status, simulated_failure, paid_at)
                VALUES (:booking_id, :method, :amount, :status, :simulated_failure, :paid_at)
            ');
            $stmtPay->execute([
                ':booking_id' => $bookingId,
                ':method' => $method,
                ':amount' => $amount,
                ':status' => $payStatus,
                ':simulated_failure' => $simulateFailure ? 1 : 0,
                ':paid_at' => $paidAt,
            ]);

            $stmtBook = $this->pdo->prepare('
                UPDATE bookings SET status = :status WHERE id = :id AND session_token = :session_token
            ');
            $stmtBook->execute([
                ':status' => $simulateFailure ? 'failed' : 'paid',
                ':id' => $bookingId,
                ':session_token' => $sessionToken,
            ]);

            $this->pdo->commit();

            if ($simulateFailure) {
                return [
                    'ok' => false,
                    'status' => 'failed',
                    'message' => 'Simulasi pembayaran gagal. Pilihan layanan tambahan Anda tetap tersimpan.',
                ];
            }

            return [
                'ok' => true,
                'status' => 'paid',
                'message' => 'Pemesanan berhasil.',
            ];
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getFullBooking(int $bookingId, string $sessionToken): ?array
    {
        $sql = '
            SELECT
                b.*,
                f.flight_code,
                f.airline,
                f.flight_date_offset,
                f.departure_time,
                f.arrival_time,
                f.duration_minutes,
                f.transit_count,
                f.seat_class,
                orig.code AS origin_code,
                orig.city AS origin_city,
                dest.code AS destination_code,
                dest.city AS destination_city,
                p.full_name AS passenger_name,
                p.phone AS passenger_phone,
                (
                    SELECT pay.method
                    FROM payments pay
                    WHERE pay.booking_id = b.id
                    ORDER BY pay.id DESC
                    LIMIT 1
                ) AS payment_method
            FROM bookings b
            INNER JOIN flights f ON f.id = b.flight_id
            INNER JOIN airports orig ON orig.id = f.origin_airport_id
            INNER JOIN airports dest ON dest.id = f.destination_airport_id
            LEFT JOIN passengers p ON p.booking_id = b.id
            WHERE b.id = :id AND b.session_token = :session_token
            LIMIT 1
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $bookingId,
            ':session_token' => $sessionToken,
        ]);
        $row = $stmt->fetch();
        if ($row === false) {
            return null;
        }

        $row['addon_decisions'] = $this->getBookingAddonDecisions($bookingId);
        return $row;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPaidOrdersBySession(string $sessionToken): array
    {
        $sql = '
            SELECT
                b.*,
                f.flight_code,
                f.airline,
                f.departure_time,
                f.arrival_time,
                orig.code AS origin_code,
                dest.code AS destination_code,
                p.full_name AS passenger_name,
                (
                    SELECT pay.method
                    FROM payments pay
                    WHERE pay.booking_id = b.id AND pay.status = "paid"
                    ORDER BY pay.id DESC
                    LIMIT 1
                ) AS payment_method
            FROM bookings b
            INNER JOIN flights f ON f.id = b.flight_id
            INNER JOIN airports orig ON orig.id = f.origin_airport_id
            INNER JOIN airports dest ON dest.id = f.destination_airport_id
            LEFT JOIN passengers p ON p.booking_id = b.id
            WHERE b.session_token = :session_token AND b.status = "paid"
            ORDER BY b.id DESC
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':session_token' => $sessionToken]);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row['addon_decisions'] = $this->getBookingAddonDecisions((int) $row['id']);
        }
        unset($row);

        return $rows;
    }
}
