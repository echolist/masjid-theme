<?php
/**
 * Template Name: Laporan Keuangan Masjid
 *
 * @package Masjid_Premium_Theme
 */

get_header(); ?>

    <section class="section-padding bg-cream" id="keuangan" style="margin-top: 75px;">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Amanah & Transparan</span>
                <h2 class="section-title">Laporan Arus Kas Bulanan</h2>
                <div class="divider-gold"></div>
            </div>

            <?php
            // Ambil statistik keuangan real-time dari database WP
            $fin_stats = darussalam_get_financial_stats();

            // Query semua transaksi untuk tabel lengkap
            $finance_args = array(
                'post_type' => 'laporan_keuangan',
                'posts_per_page' => -1,
                'post_status' => 'publish',
            );
            $finance_query = new WP_Query( $finance_args );

            // Ambil semua bulan unik yang terdaftar untuk dropdown filter
            $available_months = array();
            if ( $finance_query->have_posts() ) {
                while ( $finance_query->have_posts() ) {
                    $finance_query->the_post();
                    $date = get_post_meta( get_the_ID(), '_finance_date', true );
                    if ( $date ) {
                        $month_val = substr( $date, 0, 7 ); // Format YYYY-MM
                        $available_months[] = $month_val;
                    }
                }
                $available_months = array_unique( $available_months );
                rsort( $available_months ); // Urutkan bulan terbaru paling atas
                wp_reset_postdata();
            }

            // Jika kosong, gunakan default bulan ini
            if ( empty( $available_months ) ) {
                $available_months[] = date('Y-m');
            }
            ?>

            <!-- Financial Summary Cards -->
            <div class="financial-summary">
                <div class="finance-card card-saldo">
                    <div class="finance-card-header">
                        <span>Total Saldo Masjid</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <line x1="12" y1="10" x2="12" y2="14"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                    </div>
                    <div class="finance-amount" id="totalSaldo">Rp <?php echo number_format( $fin_stats['balance'] ?: 48750000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Pembaruan Kas: Real-time</div>
                </div>

                <div class="finance-card card-pemasukan">
                    <div class="finance-card-header">
                        <span>Pemasukan Bulan Ini</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm text-green">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                    </div>
                    <div class="finance-amount text-green" id="totalPemasukan">Rp <?php echo number_format( $fin_stats['month_in'] ?: 23400000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Dari Infaq, Sedekah & Wakaf</div>
                </div>

                <div class="finance-card card-pengeluaran">
                    <div class="finance-card-header">
                        <span>Pengeluaran Bulan Ini</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm text-red">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </div>
                    <div class="finance-amount text-red" id="totalPengeluaran">Rp <?php echo number_format( $fin_stats['month_out'] ?: 12650000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Beban Operasional & Dakwah</div>
                </div>
            </div>

            <!-- Financial Table Container -->
            <div class="finance-container">
                <div class="finance-table-header">
                    <div class="finance-selector">
                        <label for="monthFilter" class="form-label sr-only">Pilih Bulan Pembukuan</label>
                        <select id="monthFilter" class="form-select select-sm">
                            <?php 
                            $months_indonesian = array(
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            );
                            foreach ( $available_months as $m_val ) : 
                                $parts = explode( '-', $m_val );
                                $year_num = $parts[0];
                                $month_num = $parts[1];
                                $label = $months_indonesian[$month_num] . ' ' . $year_num;
                                ?>
                                <option value="<?php echo esc_attr( $m_val ); ?>"><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="finance-actions">
                        <button class="btn btn-outline-primary btn-sm" id="btnPrintPDF">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs" style="margin-right:6px;">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span>Cetak PDF Laporan</span>
                        </button>
                    </div>
                </div>

                <!-- Public Table View -->
                <div class="table-responsive">
                    <table class="finance-table" id="wpFinanceTable">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan Laporan Arus Kas</th>
                                <th>Kategori</th>
                                <th class="text-right">Pemasukan</th>
                                <th class="text-right">Pengeluaran</th>
                                <th class="text-right d-no-print">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody id="wpFinanceTableBody">
                            <?php
                            if ( $finance_query->have_posts() ) :
                                while ( $finance_query->have_posts() ) : $finance_query->the_post();
                                    $id = get_the_ID();
                                    $date = get_post_meta( $id, '_finance_date', true );
                                    $category = get_post_meta( $id, '_finance_category', true );
                                    $type = get_post_meta( $id, '_finance_type', true );
                                    $amount = floatval( get_post_meta( $id, '_finance_amount', true ) );
                                    $pdf_link = get_post_meta( $id, '_finance_pdf_link', true );
                                    
                                    $month_val = substr( $date, 0, 7 ); // Format YYYY-MM
                                    
                                    $parts = explode('-', $date);
                                    $formatted_date = isset($parts[2]) ? "{$parts[2]}/{$parts[1]}/{$parts[0]}" : $date;
                                    ?>
                                    <tr data-date="<?php echo esc_attr( $month_val ); ?>" data-type="<?php echo esc_attr( $type ); ?>" data-amount="<?php echo esc_attr( $amount ); ?>">
                                        <td><?php echo esc_html( $formatted_date ); ?></td>
                                        <td><?php the_title(); ?></td>
                                        <td><span class="kajian-badge"><?php echo esc_html( $category ); ?></span></td>
                                        
                                        <!-- Pemasukan -->
                                        <td class="text-right">
                                            <?php if ( 'pemasukan' === $type ) : ?>
                                                <span class="text-green font-bold">+ Rp <?php echo number_format( $amount, 0, ',', '.' ); ?></span>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        
                                        <!-- Pengeluaran -->
                                        <td class="text-right">
                                            <?php if ( 'pengeluaran' === $type ) : ?>
                                                <span class="text-red font-bold">- Rp <?php echo number_format( $amount, 0, ',', '.' ); ?></span>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        
                                        <!-- Lampiran PDF -->
                                        <td class="text-right d-no-print">
                                            <?php if ( $pdf_link ) : ?>
                                                <a href="<?php echo esc_url( $pdf_link ); ?>" target="_blank" class="btn btn-outline-primary btn-sm" style="padding: 4px 10px; font-size: 0.75rem;">
                                                    Unduh PDF
                                                </a>
                                            <?php else : ?>
                                                <span style="color:#aaa; font-style:italic; font-size:0.8rem;">Tidak ada</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                // Fallback static data jika database WP kosong pertama kali
                                ?>
                                <tr data-date="<?php echo date('Y-m'); ?>" data-type="pemasukan" data-amount="4850000">
                                    <td><?php echo date('d/m/Y'); ?></td>
                                    <td>Kotak Amal Jum'at Masjid</td>
                                    <td><span class="kajian-badge">Infaq Umum</span></td>
                                    <td class="text-right"><span class="text-green font-bold">+ Rp 4.850.000</span></td>
                                    <td class="text-right">-</td>
                                    <td class="text-right d-no-print"><span style="color:#aaa; font-style:italic; font-size:0.8rem;">Tidak ada</span></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-total-row">
                                <td colspan="3">Jumlah Kas Bulanan</td>
                                <td class="text-right text-green font-bold" id="tableTotalIn">Rp 0</td>
                                <td class="text-right text-red font-bold" id="tableTotalOut">Rp 0</td>
                                <td class="d-no-print"></td>
                            </tr>
                            <tr class="table-balance-row">
                                <td colspan="3">Surplus Kas Bulan Ini</td>
                                <td colspan="2" class="text-right text-green font-bold" id="tableSurplus">Rp 0</td>
                                <td class="d-no-print"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- CSS Khusus untuk menyembunyikan lampiran saat dicetak -->
            <style>
                @media print {
                    .d-no-print { display: none !important; }
                }
            </style>
        </div>
    </section>

<?php get_footer(); ?>
