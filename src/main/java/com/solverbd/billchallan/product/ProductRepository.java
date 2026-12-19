package com.solverbd.billchallan.product;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;
import java.util.Optional;

public interface ProductRepository extends JpaRepository<Product, Long> {

    @Query("""
            select p from Product p
            where (:search is null or lower(p.name) like lower(concat('%', :search, '%'))
                or lower(p.code) like lower(concat('%', :search, '%'))
                or lower(coalesce(p.category,'')) like lower(concat('%', :search, '%')))
            and (:category is null or p.category = :category)
            and (:active is null or p.isActive = :active)
            order by p.name asc
            """)
    Page<Product> search(@Param("search") String search, @Param("category") String category,
                         @Param("active") Boolean active, Pageable pageable);

    List<Product> findAllByIsActiveTrueOrderByNameAsc();
    Optional<Product> findByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCaseAndIdNot(String code, Long id);

    @Query("select distinct p.category from Product p where p.category is not null and p.category <> '' order by p.category")
    List<String> findDistinctCategories();

    @Query("select p from Product p where p.isActive = true and p.reorderLevel > 0 and p.stockQty <= p.reorderLevel order by p.name")
    List<Product> findLowStock();

    @Query("select count(p) from Product p where p.isActive = true and p.reorderLevel > 0 and p.stockQty <= p.reorderLevel")
    long countLowStock();

    @Query("select coalesce(sum(p.stockQty * p.purchasePrice), 0) from Product p where p.isActive = true")
    java.math.BigDecimal totalStockValue();
}
