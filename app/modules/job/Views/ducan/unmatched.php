<?php include __DIR__ . '/navbar.php'; ?>


<div class="admin-card">


    <div class="admin-card-header">

        <div class="admin-filters w-100">

            <input
                type="search"
                id="filter-keyword"
                class="form-control form-control-sm admin-filter-wide"
                placeholder="Tìm sản phẩm"
                aria-label="Tìm sản phẩm"
            >

        </div>

        <div class="small text-muted text-nowrap">
            Tổng <strong><?= $total ?></strong> sản phẩm
        </div>

    </div>


    <!-- TABLE -->

    <div class="table-responsive">


        <table class="table align-middle table-stack">


            <thead>

                <tr>
                    <th>#</th>
                    <th>Sản phẩm Đức An</th>
                    <th class="text-end">Giá</th>
                    <th class="text-end">Sale</th>
                    <th class="text-end">Link</th>
                </tr>

            </thead>


            <tbody id="unmatched-table-body">


            <?php if(empty($unmatched)): ?>


                <tr>

                    <td
                        colspan="5"
                        class="admin-empty"
                    >
                        Không có sản phẩm chưa MAP
                    </td>

                </tr>


            <?php else: ?>


                <?php foreach($unmatched as $index => $item): ?>


                    <tr
                        data-name="<?= strtolower(
                            htmlspecialchars(
                                $item['crawl_name']
                            )
                        ) ?>"
                    >

                        <td class="text-muted cell-hide-mobile"><?= $index + 1 ?></td>

                        <td class="cell-title"><?= htmlspecialchars($item['crawl_name']) ?></td>

                        <td class="text-end"><?= number_format($item['price']) ?></td>

                        <td class="text-end fw-semibold"><?= number_format($item['sale_price']) ?></td>

                        <td class="cell-actions text-end">

                            <a
                                href="<?= htmlspecialchars($item['crawl_url']) ?>"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-secondary"
                            >
                                Mở
                            </a>

                        </td>

                    </tr>


                <?php endforeach; ?>


            <?php endif; ?>


            </tbody>


        </table>


    </div>


</div>





<script>

document.addEventListener('DOMContentLoaded', function(){


    const input = document.getElementById('filter-keyword');

    const rows = document.querySelectorAll(
        '#unmatched-table-body tr[data-name]'
    );


    if(!input) return;



    input.addEventListener('input', function(){


        const keyword = this.value
            .toLowerCase()
            .trim();



        rows.forEach(row => {


            const name = row.dataset.name;



            row.style.display = name.includes(keyword)
                ? ''
                : 'none';


        });


    });


});

</script>
