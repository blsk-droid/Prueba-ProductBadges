{if isset($badges) && $badges}
    <div class="product-badges-container">
        {foreach from=$badges item=badge}
            <span class="product-badge badge-{$badge.position|escape:'html':'UTF-8'}" 
                  style="background-color: {$badge.bg_color|escape:'html':'UTF-8'}; color: {$badge.text_color|escape:'html':'UTF-8'};">
                {$badge.name|escape:'html':'UTF-8'}
            </span>
        {/foreach}
    </div>
{/if}
