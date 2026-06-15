<div class="panel">
    <div class="panel-heading">
        <i class="icon-tag"></i> {l s='Product Badges' d='Modules.Productbadges.Admin'}
    </div>
    <form action="{$smarty.server.REQUEST_URI|escape:'html':'UTF-8'}" method="post">
        <div class="form-group">
            <label class="control-label col-lg-3">
                {l s='Select Badges' d='Modules.Productbadges.Admin'}
            </label>
            <div class="col-lg-9">
                {if isset($all_badges) && $all_badges}
                    {foreach from=$all_badges item=badge}
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="product_badges_assigned[]" value="{$badge.id_productbadges}" 
                                {if in_array($badge.id_productbadges, $assigned_badges)}checked="checked"{/if}>
                                {$badge.name|escape:'html':'UTF-8'}
                            </label>
                        </div>
                    {/foreach}
                {else}
                    <p class="text-muted">{l s='No badges created yet.' d='Modules.Productbadges.Admin'}</p>
                {/if}
            </div>
        </div>
        <div class="panel-footer">
            <button type="submit" name="submitProductBadgesForm" class="btn btn-default pull-right">
                <i class="process-icon-save"></i> {l s='Save' d='Admin.Actions'}
            </button>
        </div>
    </form>
</div>
