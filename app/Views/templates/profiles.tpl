{* Smarty Template Inheritance: ใช้ layout.tpl เป็นโครง HTML กลาง *}
{extends file="layout.tpl"}

{block name="title"}ADOdb MVC — Profile Directory{/block}

{block name="content"}
    <h1>ทะเบียนประวัติบุคคล (ข้อมูลสมมติ)</h1>
    {* profiles ถูก assign โดย SmartyView; auto-escape เปิดใน SmartyFactory *}
    <ul>
        {foreach $profiles as $profile}
            <li>
                {$profile.name} — {$profile.occupation}
                <a href="?id={$profile.id}">JSON</a>
            </li>
        {foreachelse}
            <li>ไม่พบข้อมูลบุคคล</li>
        {/foreach}
    </ul>
{/block}
