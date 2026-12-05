<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;

class PaymentController extends BaseController
{
    public function demo(string $code)
    {
        $db = db_connect();
        $booking = $db->table('bookings')->where('code', $code)
            ->where('customer_id', session()->get('user_id'))->get()->getRowArray();
        if (!$booking) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $banks = [
            'BCA','BNI','BRI','Mandiri','CIMB Niaga','BTPN','BTN','Danamon','Permata','BSI','Maybank','OCBC','UOB','Bank Jago','Seabank',
        ];
        $ewallets = ['GoPay','OVO','Dana','ShopeePay','LinkAja','Isaku','QRIS'];
        $payment = $db->table('payments')->where('booking_id',$booking['id'])->get()->getRowArray();
        if ($booking['status'] === 'Paid') {
            return redirect()->to('/customer/payments/'.$code.'/receipt');
        }
        $virtualAccount = $this->makeVirtualAccount($code, (int) $booking['customer_id'], 'BCA');
        $event = $db->table('events')->where('id',$booking['event_id'])->get()->getRowArray();
        $customer = $db->table('users')->where('id',session()->get('user_id'))->get()->getRowArray();
        return view('customer/payment', ['booking'=>$booking,'payment'=>$payment,'banks'=>$banks,'ewallets'=>$ewallets,'virtualAccount'=>$virtualAccount,'event'=>$event,'customer'=>$customer]);
    }

    public function processDemo(string $code)
    {
        $db = db_connect();
        $booking = $db->table('bookings')->where('code', $code)
            ->where('customer_id', session()->get('user_id'))->get()->getRowArray();
        if (!$booking) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        if ($booking['status'] === 'Paid') {
            return redirect()->to('/customer/payments/'.$code.'/receipt')->with('success', 'Pembayaran sudah berhasil dan bukti tersedia.');
        }
        if ($booking['status'] === 'Expired') {
            return redirect()->to('/customer/dashboard')->with('error', 'Booking telah kedaluwarsa dan tidak dapat dibayar lagi.');
        }
        if ($booking['status'] === 'Cancelled') {
            return redirect()->to('/customer/dashboard')->with('error', 'Booking dibatalkan dan tidak dapat dibayar.');
        }
        if ($booking['status'] !== 'Pending') {
            return redirect()->back()->with('error', 'Status booking '.$booking['status'].' tidak memungkinkan pembayaran.');
        }
        $paymentType = trim((string) $this->request->getPost('payment_type'));
        $paymentName = trim((string) $this->request->getPost('payment_name'));
        $accountNumber = trim((string) $this->request->getPost('account_number'));
        if (!in_array($paymentType,['bank','ewallet'],true) || $paymentName==='') {
            return redirect()->back()->with('error','Pilih metode pembayaran yang tersedia.');
        }
        if ($paymentType==='ewallet' && $paymentName==='QRIS') {
            $accountNumber='QRIS';
        } elseif ($paymentType==='ewallet' && (!preg_match('/^08[0-9]{8,12}$/',$accountNumber))) {
            return redirect()->back()->with('error','Masukkan nomor e-wallet aktif dengan format 08xxxxxxxxxx.');
        }
        if ($paymentType==='bank') {
            if ($accountNumber === '' || !preg_match('/^[0-9]{12,20}$/', $accountNumber)) {
                $accountNumber=$this->makeVirtualAccount($code, (int) $booking['customer_id'], $paymentName);
            }
        }
        if (strtotime($booking['expires_at']) <= time()) {
            $this->expireBooking($db, (int) $booking['id']);
            return redirect()->back()->with('error', 'Batas pembayaran telah berakhir.');
        }

        $db->transBegin();
        $payment = $db->table('payments')->where('booking_id', $booking['id'])->where('status', 'Pending')->get()->getRowArray();
        if (!$payment) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Tidak ada pembayaran pending.');
        }
        $db->table('payments')->where('id', $payment['id'])->update([
            'status'=>'Paid','paid_at'=>date('Y-m-d H:i:s'),
            'payment_type'=>$paymentType,'payment_name'=>$paymentName,
            'account_number'=>$accountNumber,'payment_reference'=>'PAY-DEMO-'.strtoupper(bin2hex(random_bytes(5))),
        ]);
        $db->table('bookings')->where('id', $booking['id'])->where('status', 'Pending')
            ->update(['status'=>'Paid','updated_at'=>date('Y-m-d H:i:s')]);

        $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
        foreach ($items as $item) {
            $db->table('ticket_categories')->where('id', $item['ticket_category_id'])->set('reserved_qty','reserved_qty-'.$item['quantity'],false)->set('sold_qty','sold_qty+'. $item['quantity'],false)->update();
            $attendees = $db->table('attendees')->where('booking_item_id', $item['id'])->get()->getResultArray();
            foreach ($attendees as $attendee) {
                $rawToken = bin2hex(random_bytes(32));
                $hash = hash('sha256', $rawToken);
                do {
                    $ticketCode = 'ET-' . strtoupper(bin2hex(random_bytes(6)));
                    $ticketCodeExists = $db->table('e_tickets')->where('ticket_code',$ticketCode)->countAllResults();
                } while ($ticketCodeExists > 0);
                $db->table('e_tickets')->insert([
                    'attendee_id'=>$attendee['id'],'ticket_code'=>$ticketCode,'qr_token_hash'=>$hash,
                    'status'=>'Valid','issued_at'=>date('Y-m-d H:i:s'),
                ]);
            }
        }
        $db->transComplete();
        if ($db->transStatus() === false) return redirect()->back()->with('error', 'Pembayaran gagal diproses.');
        $db->table('activity_logs')->insert([
            'user_id'=>session()->get('user_id'),'action'=>'Pembayaran berhasil',
            'object_type'=>'booking','object_id'=>$booking['id'],'metadata_safe'=>json_encode(['code'=>$code,'status'=>'Paid']),
            'created_at'=>date('Y-m-d H:i:s'),
        ]);
        return redirect()->to('/customer/payments/'.$code.'/receipt')->with('success', 'Pembayaran demo berhasil. Bukti pembayaran dan e-ticket telah diterbitkan.');
    }

    public function qrisQr(string $code)
    {
        $db=db_connect();
        $booking=$db->table('bookings')->where('code',$code)->where('customer_id',session()->get('user_id'))->get()->getRowArray();
        if(!$booking) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $options=new QROptions([
            'outputInterface'=>QRGdImagePNG::class,
            'eccLevel'=>'H',
            'scale'=>7,
            'outputBase64'=>false,
            'imageTransparent'=>true,
        ]);
        $png=(new QRCode($options))->render('TIKETIN-DEMO|QRIS|'.$code.'|'.$booking['total']);
        return $this->response->setHeader('Content-Type','image/png')->setHeader('Cache-Control','private,no-store')->setBody($png);
    }

    public function receipt(string $code)
    {
        $data=$this->receiptData($code);
        return view('customer/receipt',['receipt'=>$data]);
    }

    public function receiptPdf(string $code)
    {
        $data=$this->receiptData($code);
        $html=view('customer/receipt_pdf',['receipt'=>$data]);
        $options=new Options();
        $options->set('isRemoteEnabled',true);
        $options->set('defaultFont','DejaVu Sans');
        $dompdf=new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4','portrait');
        $dompdf->render();
        return $this->response->setHeader('Content-Type','application/pdf')
            ->setHeader('Content-Disposition','inline; filename="Bukti-Pembayaran-'.$code.'.pdf"')
            ->setBody($dompdf->output());
    }

    private function receiptData(string $code): array
    {
        $db=db_connect(); $customerId=session()->get('user_id');
        $booking=$db->table('bookings')->where('code',$code)->where('customer_id',$customerId)->get()->getRowArray();
        if(!$booking) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $payment=$db->table('payments')->where('booking_id',$booking['id'])->get()->getRowArray();
        $event=$db->table('events')->where('id',$booking['event_id'])->get()->getRowArray();
        $customer=$db->table('users')->where('id',$customerId)->get()->getRowArray();
        $items=$db->table('booking_items')->select('category_name_snapshot,unit_price_snapshot,quantity,subtotal')->where('booking_id',$booking['id'])->get()->getResultArray();
        $tickets=$db->table('e_tickets t')->select('t.ticket_code,t.status,a.name AS attendee_name')->join('attendees a','a.id=t.attendee_id')->join('booking_items bi','bi.id=a.booking_item_id')->where('bi.booking_id',$booking['id'])->get()->getResultArray();
        return compact('booking','payment','event','customer','items','tickets');
    }

    private function makeVirtualAccount(string $code, int $customerId, string $bankName): string
    {
        $prefixes = [
            'BCA'=>'390','BNI'=>'988','BRI'=>'002','Mandiri'=>'888','CIMB Niaga'=>'800',
            'BTPN'=>'903','BTN'=>'002','Danamon'=>'800','Permata'=>'821','BSI'=>'451',
            'Maybank'=>'512','OCBC'=>'817','UOB'=>'107','Bank Jago'=>'333','Seabank'=>'886',
        ];
        $prefix=$prefixes[$bankName]??'880';
        $hash=substr(hash('sha256',$customerId.'|'.$code.'|'.$bankName),0,10);
        $digits='';
        foreach(str_split($hash) as $char){$digits.=ctype_digit($char)?$char:(string)(ord($char)%10);}
        $digits=str_pad(substr($digits,0,12),12,'0');
        return $prefix.$digits;
    }

    private function expireBooking($db, int $bookingId): void
    {
        $db->transBegin();
        $booking = $db->table('bookings')->where('id',$bookingId)->where('status','Pending')->get()->getRowArray();
        if (!$booking) { $db->transRollback(); return; }
        $items = $db->table('booking_items')->where('booking_id',$bookingId)->get()->getResultArray();
        foreach ($items as $item) {
            $db->table('ticket_categories')->where('id',$item['ticket_category_id'])->set('reserved_qty','reserved_qty-'.$item['quantity'],false)->update();
        }
        $db->table('bookings')->where('id',$bookingId)->update(['status'=>'Expired','updated_at'=>date('Y-m-d H:i:s')]);
        $db->table('payments')->where('booking_id',$bookingId)->where('status','Pending')->update(['status'=>'Expired']);
        $db->transComplete();
    }
}
