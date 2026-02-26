 <div class="column-responsive column-80">
    <div class="categories form content">
        <?= $this->Form->create($category) ?>
        <fieldset>
            <legend><?= $category->isNew() ? __('Add Category') : __('Edit Category') ?></legend>
            <?php
                echo $this->Form->control('name');
            ?>
        </fieldset>
        <?= $this->Form->button(__('Submit')) ?>
        <?= $this->Form->end() ?>
    </div>
</div>