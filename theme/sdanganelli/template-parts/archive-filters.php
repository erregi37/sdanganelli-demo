<?php
$data = sdanganelli_archive_terms();
$filters = sdanganelli_archive_filters();
if ( ! $data['root'] || is_wp_error( $data['root'] ) ) { return; }
$url = get_category_link( $data['root'] );
if ( is_wp_error( $url ) ) { return; }
$years = sdanganelli_archive_years();
if ( '' !== $filters['year'] && ! in_array( (int) $filters['year'], $years, true ) ) { $years[] = (int) $filters['year']; rsort( $years ); }
?>
<form class="sd-archive-filters" method="get" action="<?php echo esc_url( $url ); ?>" role="search" aria-label="<?php esc_attr_e( 'Filtri dell’archivio giuridico', 'sdanganelli' ); ?>">
    <?php if ( ! get_option( 'permalink_structure' ) ) : ?><input type="hidden" name="cat" value="<?php echo esc_attr( $data['root']->term_id ); ?>"><?php endif; ?>
    <div class="sd-filter-keyword">
        <label for="sd-q"><?php esc_html_e( 'Cerca una pubblicazione', 'sdanganelli' ); ?></label>
        <input id="sd-q" type="search" name="sd_q" maxlength="160" value="<?php echo esc_attr( $filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Parola chiave, titolo o argomento', 'sdanganelli' ); ?>">
    </div>
    <div class="sd-filter-grid">
        <div>
            <label for="sd-materia"><?php esc_html_e( 'Materia', 'sdanganelli' ); ?></label>
            <select id="sd-materia" name="sd_materia">
                <option value=""><?php esc_html_e( 'Tutte le materie', 'sdanganelli' ); ?></option>
                <option value="generale" <?php selected( $filters['matter'], 'generale' ); ?>><?php esc_html_e( 'Solo Diritto (generale)', 'sdanganelli' ); ?></option>
                <?php sdanganelli_archive_category_options( $data['root']->term_id, $data['categories'], $filters['matter'] ); ?>
            </select>
        </div>
        <?php if ( taxonomy_exists( 'sd_pub_type' ) ) : ?>
        <div>
            <label for="sd-tipo"><?php esc_html_e( 'Tipologia', 'sdanganelli' ); ?></label>
            <select id="sd-tipo" name="sd_tipo">
                <option value=""><?php esc_html_e( 'Tutte le tipologie', 'sdanganelli' ); ?></option>
                <?php foreach ( $data['types'] as $term ) : if ( ! $term->count && $filters['type'] !== $term->slug ) { continue; } ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters['type'], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                <?php endforeach; ?>
                <option value="non-classificata" <?php selected( $filters['type'], 'non-classificata' ); ?>><?php esc_html_e( 'Non classificata', 'sdanganelli' ); ?></option>
            </select>
        </div>
        <?php endif; ?>
        <div>
            <label for="sd-anno"><?php esc_html_e( 'Anno di pubblicazione', 'sdanganelli' ); ?></label>
            <select id="sd-anno" name="sd_anno">
                <option value=""><?php esc_html_e( 'Tutti gli anni', 'sdanganelli' ); ?></option>
                <?php foreach ( $years as $year ) : ?><option value="<?php echo esc_attr( $year ); ?>" <?php selected( $filters['year'], (string) $year ); ?>><?php echo esc_html( $year ); ?></option><?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="sd-ordine"><?php esc_html_e( 'Ordinamento', 'sdanganelli' ); ?></label>
            <select id="sd-ordine" name="sd_ordine">
                <option value="recenti" <?php selected( $filters['order'], 'recenti' ); ?>><?php esc_html_e( 'Più recenti', 'sdanganelli' ); ?></option>
                <option value="meno-recenti" <?php selected( $filters['order'], 'meno-recenti' ); ?>><?php esc_html_e( 'Meno recenti', 'sdanganelli' ); ?></option>
            </select>
        </div>
    </div>
    <div class="sd-filter-actions">
        <button type="submit"><?php esc_html_e( 'Cerca pubblicazioni', 'sdanganelli' ); ?></button>
        <a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Azzera filtri', 'sdanganelli' ); ?></a>
    </div>
    <?php if ( $filters['invalid'] ) : ?><p class="sd-filter-notice"><?php esc_html_e( 'Alcuni filtri non validi sono stati ignorati.', 'sdanganelli' ); ?></p><?php endif; ?>
</form>
