package com.solverbd.billchallan.identity;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;
import java.util.Optional;

public interface UserRepository extends JpaRepository<User, Long> {

    @Query("""
            select u from User u join fetch u.role r
            where u.username = :username or u.email = :email
            """)
    Optional<User> findWithRoleByUsernameOrEmail(@Param("username") String username, @Param("email") String email);

    @Query("""
            select u from User u join fetch u.role r
            where u.id = :id
            """)
    Optional<User> findWithRoleById(@Param("id") Long id);

    @Query("select p.code from User u join u.role r join r.permissions p where r.id = :roleId and p.isActive = true")
    List<String> findPermissionCodesByRoleId(@Param("roleId") Long roleId);

    @Query("""
            select u from User u join fetch u.role r
            where (:search is null or lower(u.username) like lower(concat('%', :search, '%'))
                or lower(u.email) like lower(concat('%', :search, '%'))
                or lower(u.fullName) like lower(concat('%', :search, '%'))
                or lower(u.userCode) like lower(concat('%', :search, '%')))
            and (:roleId is null or r.id = :roleId)
            and (:active is null or u.isActive = :active)
            order by u.id desc
            """)
    Page<User> search(@Param("search") String search, @Param("roleId") Long roleId,
                      @Param("active") Boolean active, Pageable pageable);

    Optional<User> findByUsernameIgnoreCase(String username);
    Optional<User> findByEmailIgnoreCase(String email);
    Optional<User> findByUserCodeIgnoreCase(String userCode);
    boolean existsByUsernameIgnoreCase(String username);
    boolean existsByEmailIgnoreCase(String email);
    boolean existsByUserCodeIgnoreCase(String userCode);
    boolean existsByUsernameIgnoreCaseAndIdNot(String username, Long id);
    boolean existsByEmailIgnoreCaseAndIdNot(String email, Long id);
    boolean existsByUserCodeIgnoreCaseAndIdNot(String userCode, Long id);
    long countByRoleId(Long roleId);
    boolean existsByRoleId(Long roleId);
}
