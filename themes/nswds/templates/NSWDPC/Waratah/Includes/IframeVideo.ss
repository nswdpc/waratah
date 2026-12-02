<%-- iframe video uses the base media component and implements some lazy loading extras --%>

<% if $EmbedURL %>

<iframe<% if $VideoProviderCode %> data-video-provider="{$VideoProviderCode.XML}"<% end_if %> loading="lazy" id="video-{$ID}-{$Anchor}" src="{$EmbedURL}" allow="{$AllowAttribute}" allowfullscreen></iframe>

<% end_if %>
