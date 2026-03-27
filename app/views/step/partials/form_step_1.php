<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>
<div class="form-container">
    <form action="" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        <input type="hidden" name="current_step" value="1">
        <!--row 1-->
        <div class="form-group flex-row">
            <div class="form-left">
                <h4 class="padding-option-1 border-bottom-option height-23 font-size-16 font-normal">
                    お申込み商品・サービス
                </h4>
                <div>
                    <label class="flex-center pl-30px pr-10px pt-15px">
                        コース・価格<span class="required">必須</span>
                    </label>
                    <?php echo form_error('plan_type', $errors, '<span class="error">', '</span>'); ?>
                </div>
            </div>

            <div class="form-right">
                <label class="padding-option-1 border-bottom-option height-23 font-size-26 font-normal" style="align-items: center;">
                    製品名1
                </label>

                <div class="radio-group pl-20px">
                    <div class="border-bottom-option pb-10px">
                        <div class="display-flex gap-12px mb-14px">
                            <input type="radio" name="plan_type" id="course-3-month" value="3_month" <?php echo (old('plan_type', $old) === '3_month') ? 'checked' : ''; ?>>

                            <label for="course-3-month" class="font-normal">３ヶ月フルコース</label>
                        </div>
                        <div class="pl-32px">
                            <p><span class="radio-group-color-p">定価 999,999円 ⇒ 特別価格 999,999円</span>(税込み)</p>
                        </div>
                    </div>

                    <div class="pt-10px">
                        <div class="display-flex gap-12px mb-14px">
                            <input type="radio" name="plan_type" id="course-6-month" value="6_month" <?php echo (old('plan_type', $old) === '6_month') ? 'checked' : ''; ?>>
                            <label for="course-6-month" class="font-normal">6ヶ月フルコース</label>
                        </div>

                        <div class="pl-32px">
                            <p><span class="radio-group-color-p">定価 999,999円 ⇒ 特別価格 999,999円</span>(税込み)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--row 2-->
        <div class="form-group flex-row">
            <div class="form-left">
                <label class="pl-30px pr-10px pt-15px font-normal">
                    お支払い方法<span class="required">必須</span>
                </label>
                <?php echo form_error('payment_method', $errors, '<span class="error">', '</span>'); ?>

            </div>

            <div class="form-right pt-10px pb-10px">

                <!-- Credit -->
                <div class="payment-options pb-10px pl-20px">
                    <div class="flex-center">
                        <input type="radio" name="payment_method" id="payment-credit" value="credit_card" <?php echo (old('payment_method', $old) === 'credit_card') ? 'checked' : ''; ?>>
                    </div>
                    <div class="payment-options-image">
                        <img src="pages/asset/image/image_2026_3_17.png" alt="credit">
                        <label for="payment-credit" class="font-normal">クレジットカード</label>
                    </div>
                </div>

                <div class="payment-text border-bottom-option pb-10px pl-20px">
                    <div class="pt-10px width-170">
                        <label for="card-number">カード番号</label>
                        <?php echo form_error('card_number', $errors, '<span class="error">', '</span>'); ?>
                    </div>
                    <div>
                        <input id="card-number" name="card_number" class="color-input-red width-230 required credit-field" type="text"
                            placeholder="カード番号" value="<?php echo old('card_number', $old); ?>">
                    </div>
                </div>

                <div class="payment-text border-bottom-option pb-10px pt-10px pl-20px">
                    <div class="pt-10px width-170">
                        <label>有効期限</label>
                    </div>

                    <div class="display-flex gap-12px">
                        <select id="exp-month" class="color-select-red select-placeholder width-100 credit-field" name="exp_month">
                            <option value="">選択</option>

                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?php echo $i; ?>"
                                    <?php echo (old('exp_month', $old) == $i) ? 'selected' : ''; ?>>
                                    <?php echo sprintf('%02d', $i); ?>
                                </option>
                            <?php endfor; ?>

                        </select>
                        <?php echo form_error('exp_month', $errors, '<span class="error">', '</span>'); ?>


                        <span style="font-size: 30px; font-weight: 100;">/</span>

                        <select id="exp-year" class="color-select-red select-placeholder width-100 credit-field" name="exp_year">
                            <option value="">選択</option>
                            <?php for ($i = 1; $i <= 99; $i++): ?>
                                <option value="<?php echo $i; ?>"
                                    <?php echo (old('exp_year', $old) == $i) ? 'selected' : ''; ?>>
                                    <?php echo sprintf('%02d', $i); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <?php echo form_error('exp_year', $errors, '<span class="error">', '</span>'); ?>


                        <span class="pt-6px">(西暦下２桁)</span>
                    </div>
                </div>

                <div class="payment-text border-bottom-option pb-10px pt-10px pl-20px">
                    <div class="pt-10px width-170">
                        <label for="security-code">セキュリティコード</label>
                        <?php echo form_error('security_code', $errors, '<span class="error">', '</span>'); ?>

                    </div>

                    <div>
                        <input id="security-code" name="security_code" class="color-input-red credit-field" type="text" placeholder="セキュリティコード" value="<?php echo old('security_code', $old); ?>">
                        <span class="color-blue pt-5px">セキュリティコード位置</span>
                    </div>
                </div>

                <!-- Convenience -->
                <div class="payment-options border-bottom-option pb-10px pt-10px pl-20px border-top-option">
                    <div class="flex-center">
                        <input type="radio" name="payment_method" id="payment-convenience" value="convenience_store" <?php echo (old('payment_method', $old) === 'convenience_store') ? 'checked' : ''; ?>>
                    </div>
                    <div class="payment-options-image">
                        <img src="pages/asset/image/image_2026_3_16.png" alt="convenience">
                        <label for="payment-convenience" class="font-normal pt-5px">コンビニ</label>
                    </div>
                </div>

                <!-- Bank -->
                <div class="payment-options pt-10px pl-20px">
                    <div class="flex-center">
                        <input type="radio" name="payment_method" id="payment-bank" value="bank_transfer" <?php echo (old('payment_method', $old) === 'bank_transfer') ? 'checked' : ''; ?>>
                    </div>
                    <div class="payment-options-image">
                        <img src="pages/asset/image/image_bank.png" alt="bank">
                        <div class="flex-center">
                            <label for="payment-bank" class="font-normal">銀行振込</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--row 3-->
        <div class="form-group">

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="first-name">姓名<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="first-name" name="first_name" class="color-input-red width-170" type="text" placeholder="セイ (山田)" value="<?php echo old('first_name', $old); ?>">
                    <?php echo form_error('first_name', $errors, '<span class="error">', '</span>'); ?>

                    <input id="last-name" name="last_name" class="color-input-red width-170" type="text" placeholder="メイ (太郎)" value="<?php echo old('last_name', $old); ?>">
                    <?php echo form_error('last_name', $errors, '<span class="error">', '</span>'); ?>

                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="first-pronunciation">フリガナ<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="first-pronunciation" name="first_name_pronunciation" class="color-input-red width-170" type="text" placeholder="(ヤマダ)" value="<?php echo old('first_name_pronunciation', $old); ?>">
                    <?php echo form_error('first_name_pronunciation', $errors, '<span class="error">', '</span>'); ?>

                    <input id="last-pronunciation" name="last_name_pronunciation" class="color-input-red width-170" type="text" placeholder="(タロウ)" value="<?php echo old('last_name_pronunciation', $old); ?>">
                    <?php echo form_error('last_name_pronunciation', $errors, '<span class="error">', '</span>'); ?>

                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="email">メールアドレス<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="email" name="email" class="color-input-red width-400" type="email" placeholder="例) mail@example.com" value="<?php echo old('email', $old); ?>">
                    <?php echo form_error('email', $errors, '<span class="error">', '</span>'); ?>

                </div>
            </div>

            <div class="form-group-3">
                <div class="flex-center form-left border-bottom-option pl-30px pr-10px pt-10px pb-10px">
                    <label for="zip-code">郵便番号</label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px gap-12px">
                    <input id="zip-code" name="zip_code" type="text" class="width-170" placeholder="例) 0123456789" value="<?php echo old('zip_code', $old); ?>">
                    <div class="search-container">
                        <input type="button" id="search" value="住所検索">
                    </div>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="city">住所（都道府県)<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <select id="city" name="city" class="color-select-red width-250 select-placeholder">

                    </select>
                    <?php echo form_error('city', $errors, '<span class="error">', '</span>'); ?>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-15px pb-10px">
                    <label for="address-specific">住所（市区町村郡以下<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="address-specific" name="address_specific" class="color-input-red width-400" type="text" placeholder="市区町村郡以下番地まで入力" value="<?php echo old('address_specific', $old); ?>">
                    <?php echo form_error('address_specific', $errors, '<span class="error">', '</span>'); ?>
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left border-bottom-option pl-30px pr-10px pt-10px pb-10px">
                    <label for="building">住所（建物・部屋)</label>
                </div>
                <div class="form-right display-flex border-bottom-option pt-10px pb-10px pl-20px">
                    <input id="building" name="address_building" class="width-400" type="text" placeholder="建物名と部屋番号等を入力" value="<?php echo old('address_building', $old); ?>">
                </div>
            </div>

            <div class="form-group-3">
                <div class="form-left pl-30px pr-10px pt-10px pb-10px">
                    <label for="phone">電話番号<span class="required">必須</span></label>
                </div>
                <div class="form-right display-flex pt-10px pb-10px pl-20px">
                    <input id="phone" name="phone" class="color-input-red width-250" type="text" placeholder="(ハイフン無しで入力)" value="<?php echo old('phone', $old); ?>">
                    <?php echo form_error('phone', $errors, '<span class="error">', '</span>'); ?>
                </div>
            </div>

        </div>

        <!--row 4-->
        <div class="form-group pl-30px pr-20px pt-15px" style="border-bottom: none;">
            <label for="agree" class="label-lastest pb-10px font-normal">
                利用規約 &nbsp;<span class="required">必須</span>
            </label>

            <div class="scroll-container">
                <p class="scroll-p">
                    With the exception of Nietzsche, no other madman has contributed so much to human sanity
                    as has Louis Althusser. He is mentioned twice in the Encyclopaedia Britannica as someone’s
                    teacher. There could be no greater lapse: for two important decades (the 60s and the 70s),
                    Althusser was at the eye of all the important cultural storms. He fathered quite a few of
                    them.
                    <br>
                    This newly-found obscurity forces me to summarize his work before suggesting a few (minor)
                    modifications to it.
                    <br><br>
                    (1) Society consists of practices: economic, political and ideological.<br>
                    Althusser defines a practice as:<br>
                    “Any process of transformation of a determinate product, affected by a determinate human
                    labour, using determinate means (of production)”
                </p>
            </div>

            <div class="radio-group payment-options">
                <input type="checkbox" name="agreement" id="agree" class="agree-terms" value="1" <?php echo (old('agreement', $old) == 1) ? 'checked' : ''; ?>>
                <label for="agree" class="font-normal">
                    利用規約に同意する(<span class="color-blue">利用規約を別画面で表示</span>)
                </label>
                <?php echo form_error('agreement', $errors, '<span class="error">', '</span>'); ?>
            </div>
        </div>

        <button type="submit" class="submit-btn">次へ<img src="pages/asset/image/right-chevron.png" alt="arrow" class="arrow-icon"></button>

    </form>
</div>

<script>
    const OLD_CITY = "<?php echo old('city', $old) ?? ''; ?>";
</script>
