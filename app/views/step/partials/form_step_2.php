<?php
$PREFECTURE = [
    1 => '北海道', 2 => '青森県', 3 => '岩手県', 4 => '宮城県',
    5 => '秋田県', 6 => '山形県', 7 => '福島県', 8 => '茨城県',
    9 => '栃木県', 10 => '群馬県', 11 => '埼玉県', 12 => '千葉県',
    13 => '東京都', 14 => '神奈川県', 15 => '新潟県', 16 => '富山県',
    17 => '石川県', 18 => '福井県', 19 => '山梨県', 20 => '長野県',
    21 => '岐阜県', 22 => '静岡県', 23 => '愛知県', 24 => '三重県',
    25 => '滋賀県', 26 => '京都府', 27 => '大阪府', 28 => '兵庫県',
    29 => '奈良県', 30 => '和歌山県', 31 => '鳥取県', 32 => '島根県',
    33 => '岡山県', 34 => '広島県', 35 => '山口県', 36 => '徳島県',
    37 => '香川県', 38 => '愛媛県', 39 => '高知県', 40 => '福岡県',
    41 => '佐賀県', 42 => '長崎県', 43 => '熊本県', 44 => '大分県',
    45 => '宮崎県', 46 => '鹿児島県', 47 => '沖縄県'
];
?>
<div class="form-container">
    <form action="" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <input type="hidden" name="current_step" value="2">
        <input type="hidden" name="confirm_submit" value="1">
        <input type="hidden" name="step1_payload" value="<?php echo base64_encode(json_encode($formData[0] ?? [], JSON_UNESCAPED_UNICODE)); ?>">

        <?php
        $selectedPayment = $formData[0]['payment_method'] ?? 'credit_card';
        $selectedPlan = $formData[0]['plan_type'] ?? '3_month';
        ?>

        <!--row 1-->
        <div class="form-group flex-row">
            <div class="form-left">
                <h4 class="padding-option-1 border-bottom-option height-23 font-size-16 font-normal">
                    お申込み商品・サービス
                </h4>
                <div>
                    <label class="pl-30px pr-10px pt-15px">
                        コース・価格<span class="required">必須</span>
                    </label>
                </div>
            </div>

            <div class="form-right">
                <label class="padding-option-1 border-bottom-option height-23 font-size-26 font-normal">
                    製品名1
                </label>

                <div class="radio-group pl-20px">
                    <?php if ($selectedPlan === '3_month') : ?>
                        <div class="pl-10px">
                            <div class="display-flex gap-12px mb-14px">
                                <span class="font-normal">３ヶ月フルコース</span>
                            </div>
                            <div class="pl-32px">
                                <p>
                                    <span class="radio-group-color-p">
                                        定価 999,999円 ⇒ 特別価格 999,999円
                                    </span>
                                    <span class="pl-30px">(税込み)</span>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($selectedPlan === '6_month') : ?>
                        <div class="pl-10px">
                            <div class="display-flex gap-12px mb-14px">
                                <span class="font-normal">6ヶ月フルコース</span>
                            </div>
                            <div class="pl-32px">
                                <p>
                                    <span class="radio-group-color-p">
                                        定価 999,999円 ⇒ 特別価格 999,999円
                                    </span>
                                    <span class="pl-30px">(税込み)</span>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!--row 2-->
        <div class="form-group flex-row">
            <div class="form-left">
                <label class="pl-30px pr-10px pt-15px font-normal">
                    お支払い方法<span class="required">必須</span>
                </label>
            </div>

            <div class="form-right pt-10px pb-10px">
                <?php if ($selectedPayment === 'credit_card') : ?>
                    <div class="payment-options pb-10px pl-30px">
                        <div class="payment-options-image">
                            <img src="asset/image/image_2026_3_17.png" alt="credit">
                            <span class="font-normal">クレジットカード</span>
                        </div>
                    </div>

                    <!--Credit card-->
                    <div class="payment-text border-bottom-option pb-10px">
                        <div class="pt-10px width-170">
                            <label for="card-number">カード番号 <span style="color:red">*</span></label>
                        </div>
                        <div>
                            <input id="card-number" class="width-230 height-30" type="text" placeholder="123*****9" value="<?php echo htmlspecialchars($formData[0]['card_number'] ?? ''); ?>" readonly>
                        </div>
                    </div>

                    <div class="payment-text border-bottom-option pb-10px pt-10px">
                        <div class="pt-10px width-170">
                            <label>有効期限 <span style="color:red">*</span></label>
                        </div>

                        <div class="display-flex gap-12px">
                            <select id="exp-year" class="select-placeholder width-100" name="exp_year" disabled>
                                <option value=""><?php echo htmlspecialchars($formData[0]['exp_year'] ?? ''); ?></option>
                            </select>
                            <input type="hidden" name="exp-year" value="0">

                            <span style="font-size: 30px;">/</span>

                            <select id="exp-month" class="select-placeholder width-100" name="exp_month" disabled>
                                <option value=""><?php echo htmlspecialchars($formData[0]['exp_month'] ?? ''); ?></option>

                            </select>
                            <input type="hidden" name="exp-month" value="0">
                            <span class="pt-6px">(西暦下２桁)</span>
                        </div>
                    </div>

                    <div class="payment-text pt-10px">
                        <div class="pt-10px width-170">
                            <label for="security-code">セキュリティコード <span style="color:red">*</span></label>
                        </div>

                        <div>
                            <input id="security-code" type="text" placeholder="**9" value="<?php echo htmlspecialchars($formData[0]['security_code'] ?? ''); ?>" readonly>
                            <span class="color-blue pt-5px">セキュリティコード位置</span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Convenience Store -->
                <?php if ($selectedPayment === 'convenience_store') : ?>
                    <div class="payment-options border-bottom-option pb-10px pt-10px pl-20px border-top-option">
                        <div class="payment-options-image">
                            <img src="pages/asset/image/image_2026_3_16.png" alt="convenience">
                            <label class="font-normal pt-5px">コンビニ</label>
                        </div>
                        <input type="hidden" name="payment_method" value="convenience_store">
                    </div>
                <?php endif; ?>

                <!-- Bank Transfer -->
                <?php if ($selectedPayment === 'bank_transfer') : ?>
                    <div class="payment-options pt-10px pl-20px">
                        <div class="payment-options-image">
                            <img src="pages/asset/image/image_bank.png" alt="bank">
                            <div class="flex-center">
                                <label class="font-normal">銀行振込</label>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" value="bank_transfer">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!--row 3-->
        <div class="form-group">
            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="first-name">お名前（姓名<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="first-name" class="width-170" type="text" value="<?php echo htmlspecialchars($formData[0]['first_name'] ?? ''); ?>" readonly>
                    <input id="last-name" class="width-170" type="text" value="<?php echo htmlspecialchars($formData[0]['last_name'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="kana-first">お名前フリガナ（姓名)<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="first_name_pronunciation" class="width-170" type="text" placeholder="(ヤマダ)" value="<?php echo htmlspecialchars($formData[0]['first_name_pronunciation'] ?? ''); ?>" readonly>
                    <input id="last_name_pronunciation" class="width-170" type="text" placeholder="(タロウ)" value="<?php echo htmlspecialchars($formData[0]['last_name_pronunciation'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="email">メールアドレス<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="email" class="width-400" type="email" placeholder="例) mail@example.com" value="<?php echo htmlspecialchars($formData[0]['email'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-10px pb-10px">
                    <label for="zipcode">郵便番号</label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="zip_code" type="text" class="width-170" placeholder="例) 0123456789" value="<?php echo htmlspecialchars($formData[0]['zip_code'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="prefecture">住所（都道府県)<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <select id="prefecture" class="width-250 select-placeholder" name="prefecture" disabled>
                        <option value="<?php $cityKey = $formData[0]['city'] ?? '';?>"><?php echo htmlspecialchars($PREFECTURE[$cityKey] ?? '');?></option>

                    </select>
                    <input type="hidden" name="prefecture" value="該当する都道府県を選択">

                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="address">住所（市区町村郡以下)<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="address" class="width-400" type="text" placeholder="市区町村郡以下番地まで入力" value="<?php echo htmlspecialchars($formData[0]['address_specific'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-10px pb-10px">
                    <label for="building">住所（建物・部屋)</label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="building" class="width-400" type="text" placeholder="建物名と部屋番号等を入力" value="<?php echo htmlspecialchars($formData[0]['address_building'] ?? ''); ?>" readonly>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left pl-30px pr-10px pt-10px pb-10px">
                    <label for="phone">電話番号<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex pt-10px pb-10px pl-20px">
                    <input id="phone" class="width-250" type="text" placeholder="(ハイフン無しで入力)" value="<?php echo htmlspecialchars($formData[0]['phone'] ?? ''); ?>" readonly>
                </div>
            </div>
        </div>

        <!--row 4-->
        <div class="form-group">
            <div class="pl-30px border-bottom-option">
                <p>オレンジペイメントで会員登録済みです。</p>
                <p>ログインして申込をすると、一括管理ができます。</p>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-10px pb-10px">
                    <label for="user-id">ID</label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="user-id" name="user_id" class="width-400" type="text" placeholder="ID" value="<?php echo htmlspecialchars($formData[0]['user_id'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left pl-30px pr-10px pt-10px pb-10px">
                    <label for="password">パスワード</label>
                </div>
                <div class="form-right display-flex pt-10px pb-10px pl-20px">
                    <input id="password" name="password" class="width-250" type="password" placeholder="英数字混在6文字以上">
                </div>
            </div>
        </div>

        <button type="submit" class="submit-btn">申込する<img src="pages/asset/image/right-chevron.png" alt="arrow" class="arrow-icon"></button>

    </form>
</div>
